const Product =require('../models/Product');

// ─── GET /api/products ─────────────────────────────────────────────────────────
// Public: list with search, filter, pagination
exports.getProducts = async (req, res) => {
    try{
        const { search, category, minPrice, maxPrice, page = 1, limit = 12, sort = '-createdAt' } = req.query;

        const query = { isAvailable: true };

        if (search) {
            query.for = [
                { name:         { $regex: search, $options: 'i' } },
                { description:  { $regex: search, $options: 'i' } },
            ]
        }
        if (category) {
            query.category = category;
        }
        if (minPrice || maxPrice ) {
            query.price = { }
            if (maxPrice) query.price.$gte = Number(maxPrice);
            if (minPrice) query.price.$lte = Number(minPrice);
        }

        const skip = ( Number(page) - 1 ) * Number(limit);
        const total = await Product.countDocuments(query);

        const products = await Product.find(query)
            .populate('seller', 'name businessName avatar')
            .sort(sort)
            .skip(skip)
            .limit(Number(limit));

        res.json({
            success: true,
            total,
            page: Number(page),
            pages: Math.ceil(total / Number(limit)),
            products
        })

    } catch(error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ─── GET /api/products/:id ─────────────────────────────────────────────────────
exports.getProduct = async (req, res) => {
    try {
        const product = await Product.findById(req.params.id)
            .populate('seller', 'name businessName avatar');

        if (!product) {
            return res.status(404).json({
                success: false,
                message: 'Product not found'
            })
        }

        res.json({
            success: true,
            product
        })

    } catch (error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ─── POST /api/products ────────────────────────────────────────────────────────
// Seller only
exports.createProduct = async (req, res) => {

    try {
        const { name, description, price, category, stock, preparationTime, ingredients, allergens } = req.body;

        const images = req.files ? req.files.map((file) => file.path) : [];

        const product = await Product.create({
            seller: req.user._id,
            name,
            description,
            price: Number(price),
            category,
            stock: Number(stock) || 0,
            preparationTime,
            ingredients,
            allergens,
            images
        });

        res.status(201).json({
            success: true,
            product
        })
    } catch (error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ─── PUT /api/products/:id ─────────────────────────────────────────────────────
// Seller: own products only
exports.updateProduct = async (req, res) => {
    try {
        let product = await Product.findById(req.params.id);
        if (!product) {
            return res.status(404).json({
                success: false,
                message: 'Product not found'
            })
        }

        if (product.seller.toString() !== req.user._id.toString() && req.user.role !== 'admin' ){
            return res.status(403).json({
                success: false,
                message: 'Not authorized to update this product'
            })
        }

        const updates = { ...req.body };
        if ( req.files && req.files.length > 0 ){
            updates.images = req.files.map((file) => file.path);
        }

        product = await Product.findByIdAndUpdate(req.params.id, updates, { new: true, runValidators: true });
        res.json({
            success: true,
            product
        })

    } catch (error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ─── DELETE /api/products/:id ──────────────────────────────────────────────────
exports.deleteProduct = async (req, res) => {
    try {
        const product = await Product.findById(req.params.id);
        if(!product){
            return res.status(404).json({
                success: false,
                message: 'Product not found'
            })
        }

        if (product.seller.toString() !== req.user._id.toString() && req.user.role !== 'admin' ){
            return res.status(403).json({
                success: false,
                message: 'Not authorized to update this product'
            })
        }

        await product.deleteOne();
        res.json({
            success: true,
            message: 'Product deleted successfully'
        })
    } catch (error){
        res.status(500).json({
            success: false,
            message: error.message
        })
    }
}

// ─── POST /api/products/:id/review ───────────────────────────────────────────
exports.addReview = async (req, res) => {
    try {
        const { rating, comment } = req.body;
        const product = await Product.findById(req.params.id);

        if (!product) {
            return res.status(404).json({ success: false, message: 'Product not found.' });
        }

        const alreadyReviewed = product.reviews.find(
            r => r.user.toString() === req.user._id.toString()
        );
        if (alreadyReviewed) {
            return res.status(400).json({ success: false, message: 'Product already reviewed.' });
        }

        product.reviews.push({ user: req.user._id, name: req.user.name, rating: Number(rating), comment });
        product.updateRating();
        await product.save();

        res.status(201).json({ success: true, message: 'Review added.' });
    } catch (error) {
        res.status(500).json({ success: false, message: error.message });
    }
};