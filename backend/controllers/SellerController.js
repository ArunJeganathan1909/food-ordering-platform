const Product = require("../models/Product");
const Order = require("../models/Order");

// ─── GET /api/seller/dashboard ─────────────────────────────────────────────────
exports.getDashboard = async (req, res) => {
    try {
        const sellerId = req.user._id;

        const [totalProducts, products] = await Promise.all([
            Product.countDocuments({ seller: sellerId }),
            Product.find({ seller: sellerId }).select('name price stock isAvailable rating')
        ]);

        const orders = await Order.find({'items.seller': sellerId})
            .populate('customer', 'name email')
            .sort('-createAt')
            .limit(10);

        const allOrders = await Order.find({ 'items.seller': sellerId });

        const totalRevenue = allOrders
            .filter(o => o.paymentStatus === 'paid')
            .reduce((sum, o) => {
                const sellerItems = o.items.filter(i => i.seller?.toString() === sellerId.toString());

                return sum + sellerItems.reduce((s, i) => s + i.price * i.quantity, 0);
            }, 0);

        res.json({
            success: true,
            dashboard: {
                totalProducts,
                totalOrders:  allOrders.length,
                totalRevenue,
                recentOrders: orders,
                products
            }
        });
    } catch (error) {
        res.status(500).json({ success: false, message: error.message });
    }
};

// ─── GET /api/seller/orders ────────────────────────────────────────────────────
exports.getSellerOrders = async (req, res) => {
    try{
        const orders = await Order.find({ 'items.seller': req.user._id })
            .populate('customer', 'name email phone')
            .sort('-createdAt');

        res.json({ success: true, orders });
    } catch (error){
        res.status(500).json({ success: false, message: error.message });
    }
}

// ─── GET /api/seller/products ──────────────────────────────────────────────────
exports.getSellerProducts = async (req, res) => {
    try{
        const products = await Product.find({ seller: req.user._id }).sort('-createdAt');

        res.json({ success: true, products });
    }catch(error){
        res.status(500).json({ success: false, message: error.message });
    }
}