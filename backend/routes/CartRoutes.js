const express = require("express");
const router = express.Router();
const { protect } = require("../middleware/Auth");
const {
    getCart,
    addToCart,
    updateCartItem,
    clearCart
} = require('../controllers/CartController');

router.get('/', protect, getCart);
router.post('/add', protect, addToCart);
router.put('/update', protect, updateCartItem);
router.delete('/clear', protect, clearCart);

module.exports = router;