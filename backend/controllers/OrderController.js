const Order = require('../models/Order');
const Cart  = require('../models/Cart');

// ─── POST /api/orders ──────────────────────────────────────────────────────────
exports.placeOrder = async (req, res) => {
    try {
        const { deliveryAddress, paymentMethod, specialNotes } = req.body;

        // Get user's cart
        const cart = await Cart.findOne({ user: req.user._id })
            .populate('items.product', 'name images price seller isAvailable');

        if (!cart || cart.items.length === 0) {
            return res.status(400).json({ success: false, message: 'Your cart is empty.' });
        }

        // Check all items are still available
        for (const item of cart.items) {
            if (!item.product || !item.product.isAvailable) {
                return res.status(400).json({
                    success: false,
                    message: `"${item.product?.name}" is no longer available.`
                });
            }
        }

        // Build order items array
        const orderItems = cart.items.map(item => ({
            product:  item.product._id,
            seller:   item.product.seller,
            name:     item.product.name,
            image:    item.product.images[0] || '',
            price:    item.price,
            quantity: item.quantity
        }));

        const subtotal   = orderItems.reduce((sum, i) => sum + i.price * i.quantity, 0);
        const deliveryFee = 150;
        const totalAmount = subtotal + deliveryFee;

        const order = await Order.create({
            customer: req.user._id,
            items: orderItems,
            deliveryAddress,
            paymentMethod: paymentMethod || 'cash_on_delivery',
            subtotal,
            deliveryFee,
            totalAmount,
            specialNotes
        });

        // Clear the cart after order placed
        await Cart.findOneAndUpdate({ user: req.user._id }, { $set: { items: [] } });

        res.status(201).json({ success: true, order });
    } catch (error) {
        res.status(500).json({ success: false, message: error.message });
    }
};

// ─── GET /api/orders/my-orders ─────────────────────────────────────────────────
exports.getMyOrders = async (req, res) => {
    try {
        const orders = await Order.find({ customer: req.user._id })
            .populate('items.product', 'name images')
            .sort('-createdAt');

        res.json({ success: true, orders });
    } catch (error) {
        res.status(500).json({ success: false, message: error.message });
    }
};

// ─── GET /api/orders/:id ───────────────────────────────────────────────────────
exports.getOrder = async (req, res) => {
    try {
        const order = await Order.findById(req.params.id)
            .populate('customer', 'name email phone')
            .populate('items.product', 'name images');

        if (!order) {
            return res.status(404).json({ success: false, message: 'Order not found.' });
        }

        // Allow only the customer, the seller, or admin to view
        const isCustomer = order.customer._id.toString() === req.user._id.toString();
        const isSeller   = order.items.some(i => i.seller?.toString() === req.user._id.toString());
        const isAdmin    = req.user.role === 'admin';

        if (!isCustomer && !isSeller && !isAdmin) {
            return res.status(403).json({ success: false, message: 'Not authorized.' });
        }

        res.json({ success: true, order });
    } catch (error) {
        res.status(500).json({ success: false, message: error.message });
    }
};

// ─── PUT /api/orders/:id/status ────────────────────────────────────────────────
// Seller/Admin can update status
exports.updateOrderStatus = async (req, res) => {
    try {
        const { status, note } = req.body;
        const validStatuses = ['confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled'];

        if (!validStatuses.includes(status)) {
            return res.status(400).json({ success: false, message: 'Invalid status.' });
        }

        const order = await Order.findById(req.params.id);
        if (!order) {
            return res.status(404).json({ success: false, message: 'Order not found.' });
        }

        order.orderStatus = status;
        if (status === 'delivered') order.paymentStatus = 'paid';
        if (note) order.statusHistory.push({ status, note });

        await order.save();
        res.json({ success: true, order });
    } catch (error) {
        res.status(500).json({ success: false, message: error.message });
    }
};