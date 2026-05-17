const jwt = require('jsonwebtoken');
const { validationResult } = require('express-validator');
const User = require('../models/User');

const genrerateToken = (id) =>
    jwt.sign({ id }, process.env.JWT_EXPIRE, { expiresIn: process.env.JWT_EXPIRE || '7d' });

const sendToken = (user, statusCode, res) => {
    const token = genrerateToken(user._id);
    res.status(statusCode).json({
        success: true,
        token,
        user: {
            _id: user._id,
            name: user.name,
            email: user.email,
            role: user.role,
            isApproved: user.isApproved,
            businessName: user.businessName,
            avatar: user.avatar,
        }
    });
};

// ---- POST /api/auth/register -----------------------------------
exports.register = async (req, res) => {
    const errors = validationResult(req);
    if (!errors.isEmpty()) {
        return res.status(400).json({ success: false, errors: errors.array() });
    }

    const { name, email, password, phone, role, businessName, businessAddress } = req.body;

    try{
        const existingUser = await User.findOne({ email });
        if (existingUser) {
            return res.status(400).json({
                success: false,
                message: 'Email Already Exists',
            });
        }

        const allowedRoles = ['customer', 'seller'];
        const userRole = allowedRoles.includes(role) ? role : 'customer';

        const user = await User.create({
            name, email, password, phone,
            role: userRole,
            businessName: userRole === ' seller' ? businessName : undefined,
            businessAddress: userRole === 'seller'? businessName : undefined
        });

        sendToken(user, 201, res);
    } catch (error){
        res.status(500).json({ success: false, message: error.message });
    }
}

// ---- POST /api/auth/login ----------------------------------
exports.login = async (req, res) => {
    const { email, password } = req.body;

    if( !email || !password ){
        return res.status(400).json({
            success: false,
            message: 'Please provide email and password',
        })
    }

    try{
        const user = await User.findOne({ email }).select('+password');
        if(!user || !(await user.matchPassword(password))){
            return res.status(401).json({
                success: false,
                message: 'Invalid email or password',
            })
        }

        if(!user.isActive){
            return res.status(403).json({
                success: false,
                message: 'Your account has beed deactivated',
            })
        }

        sendToken(user, 201, res);
    }catch(error){
        res.status(500).json({
            success: false,
            message: error.message,
        })
    }
}

// ---- GET /api/auth/me ---6--------------------------------
exports.getMe = async (req, res) => {
    try{
        const user = await User.findById(req.user._id);
        res.json({
            success: true,
            user
        })
    } catch(error){
        res.status(500).json({
            success: false,
            message: error.message,
        })
    }
}

// ---- PUT /api/auth/update-profile -----------------------------------
exports.updateProfile = async(req, res) => {
    try{
        const { name, phone, address, businessName, businessAddress } = req.body;

        const updatedUser = await User.findByIdAndUpdate(
            req.user._id,
            { name, phone, address, businessName, businessAddress },
            { new: true, runValidators: true }
        );

        res.json({
            success: true,
            message: 'Updated profile',
            user: updatedUser
        })
    } catch (error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ---- PUT /api/auth/change-password -----------------------------------
exports.changePassword = async(req, res) => {
    try{
        const { currentPassword, newPassword } = req.body;

        const user = await User.findById(req.user._id).select('+password');
        if(!(await user.matchPassword(currentPassword))){
            return res.status(400).json({
                success: false,
                message: 'Current password does not match',
            })
        }

        user.password = newPassword;
        await user.save();

        res.json({
            success: true,
            message: 'Password updated successfully'
        })
    } catch (error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}