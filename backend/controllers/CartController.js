const Cart = require('../models/Cart');
const Product = require('../models/Product');

// ─── GET /api/cart ─────────────────────────────────────────────────────────────
exports.getCart = async (req, res) => {
    try {
        const cart = await Cart.findOne({ user: req.user._id })
            .populate('items.product', 'name images price isAvailable');

        if (!cart) {
            return res.json({ success: true, cart: { items: [], total: 0 } });
        }

        res.json({
            success: true,
            cart
        })
    } catch (error){
        res.status(500).json({ success: false, message: error.message });
    }
}

// ─── POST /api/cart/add ────────────────────────────────────────────────────────
exports.addToCart = async (req, res) => {
    try{
        const { productId, quantity = 1 } = req.body;

        const product = await Product.findById(productId);
        if (!product || !product.isAvailable){
            return res.status(404).json({ success: false, message: 'Product not found or unavailable' });
        }

        let cart = await Cart.findOne({ user: req.user_id });

        if (!cart){
            cart = await Cart.create({
                user: req.user._id,
                items: [{
                    product: productId,
                    quantity,
                    price: product.price
                }]
            })
        } else {
            const itemIndex = cart.items.findIndex(i => i.product.toString() === productId );

            if(itemIndex > -1){
                cart.items[itemIndex].quantity += Number(quantity);
            } else {
                cart.items.push({
                    product: productId,
                    quantity,
                    price: product.price
                })
            }

            await cart.save();
        }

        await cart.populate('items.product', 'name images price');
        res.json({
            success: true,
            cart
        })
    } catch (error){
        res.status(500).json({ success: false, message: error.message });
    }
}

// ─── PUT /api/cart/update ──────────────────────────────────────────────────────
exports.updateCartItem = async (req, res) => {
    try {
        const { productId, quantity } = req.body;

        const cart = await Cart.findOne({ user: req.user._id });
        if (!cart) {
            return res.status(404).json({ success: false, message: 'Cart not found.' });
        }

        const itemIndex = cart.items.findIndex(i => i.product.toString() === productId);
        if (itemIndex === -1) {
            return res.status(404).json({ success: false, message: 'Item not in cart.' });
        }

        if (quantity <= 0) {
            cart.items.splice(itemIndex, 1); // remove item
        } else {
            cart.items[itemIndex].quantity = Number(quantity);
        }

        await cart.save();
        res.json({ success: true, cart });
    } catch(error){
        res.status(500).json({ success: false, message: error.message });
    }
}

// ─── DELETE /api/cart/clear ────────────────────────────────────────────────────
exports.clearCart = async (req, res) => {
    try {
        await Cart.findOneAndUpdate(
            { user: req.user._id },
            { $set: { items: [] } }
        );
        res.json({
            success: true,
            message: 'Cart cleared successfully.'
        })
    } catch (error){
        res.status(500).json({ success: false, message: error.message });
    }
}