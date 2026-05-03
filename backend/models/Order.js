const mongoose = require('mongoose');

const orderItemSchema = new mongoose.Schema({
    product:    { type: mongoose.Schema.Types.ObjectId, ref: 'Product', required: true },
    seller:     { type: mongoose.Schema.Types.ObjectId, ref: 'User', required: true },
    name:       { type: String, required: true },
    image:      { type: String },
    price:      { type: Number, required: true },
    quantity:   { type: Number, required: true, min: 1}
});

const orderSchema = new mongoose.Schema({
    customer: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'User',
        required: true
    },
    items: [orderItemSchema],
    deliveryAddress: {
        street:     { type: String, required: true },
        city:       { type: String, required: true },
        province:   { type: String, required: true },
        postalCode: { type: String }
    },
    paymentMethod: {
        type: String,
        enum: ['cash_on_delivery', 'card'],
        default: 'cash_on_delivery'
    },
    paymentStatus: {
        type: String,
        enum: ['pending', 'paid', 'failed', 'refunded'],
        default: 'pending'
    },
    orderStatus: {
        type: String,
        enum: ['pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled'],
        default: 'pending'
    },
    subtotal: { type: Number, required: true },
    deliveryFee: { type: Number, default: 150 },
    totalAmount: { type: Number, required: true },
    specialNotes: { type: String, maxLength: 500},
    statusHistory: [{
        status: String,
        timestamp: { type: Date, default: Date.now },
        note: String
    }]
}, { timestamps: true });

orderSchema.pre('save', function (next) {
    if (this.isModified('orderStatus')){
        this.statusHistory.push({
            status: this.orderStatus
        });
    }
    next();
});

module.exports = mongoose.model('Order', orderSchema);