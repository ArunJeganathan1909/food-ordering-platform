const express = require("express");
const router = express.Router();
const { protect, authorize, approvedSeller } = require('../middleware/Auth');
const {
    getDashboard,
    getSellerOrders,
    getSellerProducts
} = require('../controllers/SellerController');

router.use(protect, authorize('seller', 'admin'), approvedSeller);

router.get('/dashboard', getDashboard);
router.get('/orders', getSellerOrders);
router.get('/products', getSellerProducts);

module.exports = router;