const jwt = require("jsonwebtoken");
const User = require("../models/User");

// ─── Verify JWT token ──────────────────────────────────────────────────────────
exports.protect = async (req, res, next) => {
    let token;

    if (req.headers.authorization && req.headers.authorization.startsWith("Bearer ")) {
        token = req.headers.authorization.split(' ')[1];
    }

    if (!token) {
        return res.status(401).json({
            success: false,
            message: "Not authorized. Please login."
        })
    }

    try {
        const decoded = jwt.verify(token, process.env.JWT_SECRET);
        req.user = await User.findById(decoded.id).select('-password');

        if (!req.user || !req.user.isActive) {
            return res.status(401).json({
                success: false,
                message: "User not found or account deactivated."
            })
        }

        next();

    } catch (error){
        return res.status(401).json({
            success: false,
            message: "Invalid or expired token."
        })
    }
}

// ─── Role-based access control ─────────────────────────────────────────────────
// Usage: authorize('admin')  or  authorize('seller', 'admin')
exports.authorize = (...roles) => {
    return (req, res, next) => {
        if (!roles.includes(req.user.role)) {
            return res.status(403).json({
                success: false,
                message: `Access denies. Required role: ${roles.join(' or ')}`
            })
        }
        next();
    }
}

// ─── Check seller is approved ──────────────────────────────────────────────────
exports.approvedSeller = (req, res, next) => {
    if (req.user.role === "seller" && !req.user.isActive) {
        return res.status(403).json({
            success: false,
            message: "Your seller account is pending admin approval."
        })
    }
    next();
}