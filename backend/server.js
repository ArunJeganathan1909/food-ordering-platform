const express = require('express');
const mongoose = require('mongoose');
const cors = require('cors');
const rateLimit = require('express-rate-limit');
require('dotenv').config();

const app = express();

const limiter = rateLimit({
    windowMs: 15 *60 * 1000,
    max: 100,
    message: {
        success: false,
        message: 'Too many requests. please try again later.'
    }
});

app.use(cors({
    origin: process.env.FRONTEND_URL || 'http://localhost',
    credentials: true
}));
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use('/api', limiter);

app.use('/uploads', express.static('uploads'));

app.use('/api/auth', require('./routes/AuthRoutes'));
app.use('/api/products', require('./routes/ProductRoutes'));
app.use('/api/orders', require('./routes/OrderRoutes'));
app.use('/api/cart', require('./routes/CartRoutes'));
app.use('/api/seller', require('./routes/SellerRoutes'));
app.use('/api/admin', require('./routes/AdminRoutes'));

// ─── Health Check ─────────────────────────────────────────────────────────────
app.get('/api/health', (req, res) => {
    res.json({ success: true, message: 'HomeMade Foods API is running 🍱', env: process.env.NODE_ENV });
});

// ─── 404 Handler ──────────────────────────────────────────────────────────────
app.use((req, res) => {
    res.status(404).json({ success: false, message: `Route ${req.originalUrl} not found` });
});

// ─── Global Error Handler ─────────────────────────────────────────────────────
app.use((err, req, res, next) => {
    console.error('Error:', err.message);
    res.status(err.status || 500).json({
        success: false,
        message: err.message || 'Internal server error'
    });
});

// ─── Connect to MongoDB Atlas & Start Server ───────────────────────────────────
mongoose.connect(process.env.MONGO_URI)
    .then(() => {
        console.log('MongoDB Atlas connected successfully.');
        const PORT = process.env.PORT || 5000;
        app.listen(PORT, () => console.log(`Server running on http://localhost:${PORT}`));
    })
.catch((err) => {
    console.error('MongoDB connection failed:', err.message);
    process.exit(1);
})