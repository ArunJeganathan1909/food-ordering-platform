const express = require('express');
const router = express.Router();
const { body } = require('express-validator');
const { protect } = require('../middleware/Auth');
const {
    register,
    login,
    getMe,
    updateProfile,
    changePassword
} = require('../controllers/AuthController');

const registerValidation = [
    body('name').trim().notEmpty().withMessage('Name is required'),
    body('email').notEmpty().withMessage('Email is required'),
    body('password').isLength({ min: 8 }).withMessage('Password must be at least 8 characters')
];

router.post('/register', registerValidation, register);
router.post('/login', login);
router.get('/me', protect, getMe);
router.put('/update-profile', protect, updateProfile);
router.put('/change-password', protect, changePassword);

module.exports = router;