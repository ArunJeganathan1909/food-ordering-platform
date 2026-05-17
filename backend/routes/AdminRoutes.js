const express = require('express');
const router = express.Router();
const { protect, authorize } = require('../middleware/Auth');
const {
    getDashboard,
    getAllUsers,
    approveSeller,
    toggleUserStatus,
    deleteProduct
} = require('../controllers/AdminController');

router.use(protect, authorize('admin'));

router.get('/dashboard', getDashboard);
router.get('/users', getAllUsers);
router.put('sellers/:id/approve', approveSeller);
router.put('/users/:id/toggle', toggleUserStatus);
router.delete('/products/:id', deleteProduct);

module.exports = router;