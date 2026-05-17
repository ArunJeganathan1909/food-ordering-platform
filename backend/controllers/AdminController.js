const User = require('../models/User');
const Product = require('../models/Product');
const Order = require('../models/Order');

// ─── GET /api/admin/dashboard ──────────────────────────────────────────────────
exports.getDashboard = async (req, res) => {
    try{
        const [totalUsers, totalSellers, pendingSellers, totalProducts, totalOrders, recentOrders] = await Promise.all([
            User.countDocuments({ role: 'customer' }),
            User.countDocuments({ role: 'seller', isApproved: true }),
            User.countDocuments({ role: 'seller', isApproved: false }),
            Product.countDocuments(),
            Order.countDocuments(),
            Order.find().populate('customer', 'name email').sort('-createdAt').limit(10)
        ]);

        const revenue = await Order.aggregate([
            { $match: { paymentStatus: 'paid' } },
            { $group: { _id: null, total: { $sum: '$totalAmount' } } }
        ]);

        res.json({
            success: true,
            dashboard: {
                totalUsers,
                totalSellers,
                pendingSellers,
                totalProducts,
                totalOrders,
                totalRevenue: revenue[0]?.total || 0,
                recentOrders
            }
        })
    } catch(error){
        res.status(500).json({
            success: false,
            message: error.message,
        })
    }
}

// ─── GET /api/admin/users ──────────────────────────────────────────────────────
exports.getAllUsers = async (req, res) => {
    try {
        const { role, page =1, limiit = 20 } = req.query;
        const query = role ? { role } : {};

        const users = await User.find(query)
            .sort('-createdAt')
            .skip((page - 1) * limit)
            .limit(Number(limit));

        const total = await User.countDocuments(query)
        res.json({
            success: true,
            total,
            users
        })
    } catch (error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ─── PUT /api/admin/sellers/:id/approve ───────────────────────────────────────
exports.approveSeller = async (req, res) => {
    try{
        const user = await User.findByIdAndUpdate(
            req.params.id,
            { isApproved: true },
            { new: true }
        );

        if(!user || user.role !== 'seller'){
            return res.status(404).json({ success: false, message: 'Seller not found.' });
        }

        res.json({
            success: true,
            message: `Seller "${user.name}" approved.`,
            user
        })
    } catch(error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ─── PUT /api/admin/users/:id/toggle ──────────────────────────────────────────
exports.toggleUserStatus = async (req, res) => {
    try{
        const user = await User.findById(req.params.id);
        if(!user){
            return res.status(404).json({ success: false, message: 'User not found.' });
        }

        user.isActive = !user.isActive;
        await user.save();

        res.json({
            success: true,
            message: `User ${user.isActive ? 'activated' : 'deactivated'} `,
            user
        })

    } catch (error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ─── DELETE /api/admin/products/:id ───────────────────────────────────────────
exports.deleteProduct = async (req, res) => {
    try {
        const product = await Product.findByIdAndDelete(req.params.id);
        if(!product){
            return res.status(404).json({ success: false, message: 'Product not found.' });
        }
        res.json({
            success: true,
            message: 'Product removed by admin.'
        })
    } catch(error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}