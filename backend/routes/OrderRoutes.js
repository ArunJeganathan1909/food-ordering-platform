const express = require("express");
const router = express.Router();
const { protect, authorize } = require('../middleware/Auth');
const {
    placeOrder,
    getMyOrders,
    getOrder,
    updateOrderStatus
} = require('../controllers/OrderController');

router.post('/', protect, authorize('customer'), placeOrder);
router.get('/my-orders', protect, getMyOrders);
router.get('/:id', protect, getOrder);
router.put('/:id/status', protect, updateOrderStatus);

module.exports = router;