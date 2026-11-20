from pathlib import Path
from PIL import Image

# Locate product images
image_folder = Path("public/images/products")

# Find all PNG files
png_files = list(image_folder.rglob("*.png"))

print(f"Found {len(png_files)} PNG images")

for png_file in png_files:

    # Generate WebP filename
    webp_file = png_file.with_suffix(".webp")

    # Convert image
    with Image.open(png_file) as image:
        image.save(
            webp_file,
            "WEBP",
            quality=85,
            method=6
        )

    print(f"Converted: {png_file.name} → {webp_file.name}")

print("Conversion complete!")
