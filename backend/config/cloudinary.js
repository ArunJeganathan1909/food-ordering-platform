const multer = require("multer");
const cloudinary = require("cloudinary").v2;
const fs = require("fs");

cloudinary.config({
    cloud_name: process.env.CLOUDINARY_CLOUD_NAME,
    api_key:    process.env.CLOUDINARY_API_KEY,
    api_secret: process.env.CLOUDINARY_API_SECRET,
});

// Multer saves file temporarily to /uploads folder
const upload = multer({
    dest: "uploads/",
    limits: { fileSize: 5 * 1024 * 1024 }, // 5MB
    fileFilter: (req, file, cb) => {
        if (file.mimetype.startsWith("image/")) {
            cb(null, true);
        } else {
            cb(new Error("Only image files are allowed."), false);
        }
    },
});

// Upload a single local file path to Cloudinary, then delete the temp file
const uploadToCloudinary = async (filePath) => {
    try {
        const result = await cloudinary.uploader.upload(filePath, {
            folder:         "homemade-foods/products",
            transformation: [{ width: 800, height: 800, crop: "limit", quality: "auto" }],
        });

        // Delete the temp file from local /uploads after successful upload
        fs.unlink(filePath, (err) => {
            if (err) console.error("Failed to delete temp file:", err.message);
        });

        return result.secure_url; // return the Cloudinary HTTPS URL
    } catch (error) {
        // Still clean up even if Cloudinary upload fails
        fs.unlink(filePath, () => {});
        throw new Error("Cloudinary upload failed: " + error.message);
    }
};

// Upload multiple files (used in product create/update routes)
const uploadManyToCloudinary = async (files) => {
    return Promise.all(files.map((file) => uploadToCloudinary(file.path)));
};

module.exports = { upload, uploadToCloudinary, uploadManyToCloudinary, cloudinary };