const express = require('express');
const router = express.Router();
const { protect, authorize, approvedSeller } = require('../middleware/Auth');
const { upload } = require('../config/cloudinary');
const {
    getProducts,
    getProduct,
    createProduct,
    updateProduct,
    deleteProduct,
    addReview
} = require('../controllers/ProductController');

router.get('/', getProducts);
router.get('/:id', getProduct);

router.post('/',
    protect,
    authorize('seller', 'admin'),
    approvedSeller,
    upload.array('images', 5),
    createProduct
)

router.put('/:id',
    protect,
    authorize('seller', 'admin'),
    upload.array('images', 5),
    updateProduct
)

router.delete('/:id', protect, authorize('seller', 'admin'), deleteProduct);

router.post('/:id/review', protect, authorize('customer'), addReview);

module.exports = router;