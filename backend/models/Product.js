const mongoose = require('mongoose');

const reviewSchema = new mongoose.Schema({
    user: { type: mongoose.Schema.Types.ObjectId, ref: 'User', required: true },
    name: { type: String, required: true },
    rating: { type: Number, required: true, min: 1, max: 5 },
    comment: { type: String, required: true }
}, { timestamps: true });

const productSchema = new mongoose.Schema({
    seller: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'User',
        required: true
    },
    name: {
        type: String,
        required: [true, 'Product name is required'],
        trim: true,
        maxlength: [200, 'Product name is too long']
    },
    description: {
        type: String,
        required: [true, 'Product description is required'],
        maxLength: [2000, 'Product description is too long']
    },
    price: {
        type: Number,
        required: [true, 'Product price is required'],
        min: [0, 'Price cannot be nagative']
    },
    category: {
        type: String,
        required: true,
        enum: ['Rice & Curry', 'Snacks', 'Desserts', 'Beverages', 'Baked Goods', 'Pickles & Condiments', 'Other']
    },
    images: [{
        type: String,
    }],
    stock: {
        type: Number,
        default: 0,
        min: 0,
    },
    isAvailable: {
        type: Boolean,
        default: true
    },
    preparationTime: {
        type: String,
        default: '30-45 mins'
    },
    ingredients: [{type: String}],
    allergens: [{type: String}],
    reviews: [reviewSchema],
    ratings: {type: Number, default: 0},
    numReviews: {type: Number, default: 0},
}, { timestamps: true });

productSchema.methods.updateRating = function () {
    if(this.reviews.length === 0){
        this.rating = 0;
        this.numReviews = 0;
    } else {
        const total = this.reviews.reduce((acc, r) => acc +r.rating,0);
        this.rating = Math.round((total / this.reviews.length) * 10) /10;
        this.nimReviews = this.reviews.length;
    }
};

module.exports = mongoose.model('Product', productSchema);