# Portal Perpustakaan Cendekia - Image Assets Mapping

## Source: Google Stitch Design Exports

### Hero Section
- **Stitch path**: `design/beranda_desktop_perpustakaan_cendekia/images/image_1.png`
- **Destination**: `public/images/library-hero.png`
- **Page**: Home (`resources/views/public/home.blade.php`)
- **Purpose**: Hero section background image - modern university library interior

### Director Message Portrait
- **Stitch path**: `design/beranda_desktop_perpustakaan_cendekia/images/image_2.png`
- **Destination**: `public/images/director-portrait.jpg` (to be created/copied)
- **Page**: Home (`resources/views/public/home.blade.php`)
- **Purpose**: Director's welcome message portrait

### Book Covers (Featured Collection)
- **Stitch path**: `design/katalog_koleksi_buku/images/image_3.png`
- **Destination**: `public/images/featured-book-1.jpg` (to be created)
- **Page**: Home + Catalog (`resources/views/public/home.blade.php`, `resources/views/public/katalog.blade.php`)
- **Purpose**: Featured book collection cover images

### Facility Images (from katalog_koleksi_buku)
- **Stitch path**: `design/katalog_koleksi_buku/images/image_1.png`
- **Destination**: `public/images/facility-computer-lab.jpg`
- **Page**: Home + Fasilitas (`resources/views/public/home.blade.php`, `resources/views/public/fasilitas.blade.php`)
- **Purpose**: Komputer Lab facility photograph

- **Stitch path**: `design/katalog_koleksi_buku/images/image_2.png`
- **Destination**: `public/images/facility-digital-library.jpg`
- **Page**: Home + Fasilitas
- **Purpose**: Koleksi Digital facility photograph

- **Stitch path**: `design/katalog_koleksi_buku/images/image_3.png`
- **Destination**: `public/images/facility-discussion-room.jpg`
- **Page**: Home + Fasilitas
- **Purpose**: Ruang Diskusi / Cafe Buku facility photograph

### Reading Room Image (from mobile design)
- **Stitch path**: `design/beranda_mobile_perpustakaan_cendekia/images/image_1.png`
- **Destination**: `public/images/facility-reading-room.jpg`
- **Page**: Home + Fasilitas
- **Purpose**: Ruang Baca facility photograph

### Statistics Icons & Design Tokens
- **Stitch path**: All design tokens defined in `code.html` Tailwind config
- **Destination**: N/A (configured via Tailwind CDN)
- **Page**: All pages
- **Purpose**: Color palette, font families, spacing, border radii, transition durations

### Key Design Tokens (from Stitch code.html)
The following design specifications were extracted from the original Stitch exports and must be preserved:

**Color Palette:**
- Deep Navy: `#0F172A`
- Classic Navy: `#1E3A5F`
- Muted Blue: `#334E68`
- Soft Gray: `#E5E7EB`
- Light Gray: `#F3F4F6`
- Pure White: `#FFFFFF`

**Typography:**
- Display: Playfair Display, serif
- Body: Plus Jakarta Sans, sans-serif
- Headline, Title, Label variants with specific font sizes

**Layout & Spacing:**
- Section: 64px margin
- Page margin: 24px
- Gutter sizes: gutter-xs (4px), gutter-sm (8px), gutter-md (16px), gutter-lg (24px), gutter-xl (32px)
- Border radii: sm (6px), DEFAULT (8px), md (12px), lg (16px), xl (24px), full (9999px)

**Components:**
- Top Utility Bar: hidden md:block, bg-deep-navy, border-b border-classic-navy
- Main Navbar: sticky top-0 z-40 bg-deep-navy text-pure-white border-b border-classic-navy shadow-sm
- Featured books: grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3
- Facility cards: grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3
- Book cards: rounded-lg bg-white shadow-sm hover:shadow-md

**Images referenced in Stitch:**
- `images/image_1.png` - Hero background (library interior)
- `images/image_2.png` - Director portrait
- `images/image_3.png` - Book cover (Arsitektur Pengetahuan Nusantara)
- `images/image_4.png` - Not explicitly referenced in code.html but part of the design set
- `images/image_5.png` - Not explicitly referenced in code.html but part of the design set
- `images/image_6.png` - Not explicitly referenced in code.html but part of the design set

---
*Document generated for Phase 2 - Restore All Missing Images*