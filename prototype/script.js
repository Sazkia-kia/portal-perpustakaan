// =====================================================
// Portal Perpustakaan Cendekia - Prototype JavaScript
// Fitur: Navigasi mobile, Hamburger menu, Search buku
// =====================================================

document.addEventListener('DOMContentLoaded', function() {
  // ========== Hamburger Menu Toggle ==========
  const hamburger = document.getElementById('navbarHamburger');
  const navbarMenu = document.getElementById('navbarMenu');

  if (hamburger && navbarMenu) {
    hamburger.addEventListener('click', function() {
      hamburger.classList.toggle('active');
      navbarMenu.classList.toggle('active');
      document.body.style.overflow = navbarMenu.classList.contains('active') ? 'hidden' : '';
    });
  }

  // Tutup menu mobile saat link diklik
  const navbarLinks = document.querySelectorAll('.navbar-menu a');
  navbarLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (hamburger && navbarMenu) {
        hamburger.classList.remove('active');
        navbarMenu.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  });

  // ========== Simple Book Search ==========
  const bookSearch = document.getElementById('bookSearch');
  const booksGrid = document.getElementById('booksGrid');

  // Data buku statis (prototype)
  const booksData = [
    {
      id: 1,
      title: 'Pemrograman Web Modern',
      author: 'Andi Wijaya',
      publisher: 'PT penerbit Andi',
      year: 2023,
      isbn: '978-602-256-123-4',
      category: 'Teknologi',
      description: 'Panduan komprehensif tentang pengembangan web modern.',
      cover: 'https://via.placeholder.com/300x400/0f172a/ffffff?text=Web',
      stock: 15
    },
    {
      id: 2,
      title: 'Sistem Informasi Manajemen',
      author: 'Siti Nurhaliza',
      publisher: 'Penerbit Raja Grafindo',
      year: 2022,
      isbn: '978-602-123-456-7',
      category: 'Sains',
      description: 'Pembahasan mendalam tentang sistem informasi dalam manajemen.',
      cover: 'https://via.placeholder.com/300x400/1e3a5f/ffffff?text=Sistem',
      stock: 8
    },
    {
      id: 3,
      title: 'Perancangan Database',
      author: 'Budi Santoso',
      publisher: 'Penerbit Informatika',
      year: 2021,
      isbn: '978-602-987-654-3',
      category: 'Teknologi',
      description: 'Pelajaran tentang konsep dan desain database relasional.',
      cover: 'https://via.placeholder.com/300x400/334e68/ffffff?text=Database',
      stock: 22
    },
    {
      id: 4,
      title: 'Metode Riset Ilmiah',
      author: 'Fatmawati',
      publisher: 'PT Elex Media Komputindo',
      year: 2023,
      isbn: '978-602-567-890-1',
      category: 'Sains',
      description: 'Panduan lengkap tentang metodologi penelitian ilmiah.',
      cover: 'https://via.placeholder.com/300x400/c9a66b/ffffff?text=Riset',
      stock: 30
    },
    {
      id: 5,
      title: 'Pengantar Ilmu Komputer',
      author: 'Reza Ahmad',
      publisher: 'Penerbit Andi',
      year: 2022,
      isbn: '978-602-234-567-8',
      category: 'Teknologi',
      description: 'Pengantar dasar-dasar untuk pemula dalam ilmu komputer.',
      cover: 'https://via.placeholder.com/300x400/0f172a/ffffff?text=Komputer',
      stock: 5
    },
    {
      id: 6,
      title: 'Buku Pintar Bahasa Inggris',
      author: 'Dewi Lestari',
      publisher: 'Penerbit Gramedia',
      year: 2020,
      isbn: '978-602-345-678-9',
      category: 'Bahasa',
      description: 'Buku pengantar untuk mempelajari bahasa Inggris.',
      cover: 'https://via.placeholder.com/300x400/1e3a5f/ffffff?text=B Inggris',
      stock: 12
    }
  ];

  // Render buku ke grid
  function renderBooks(filteredBooks = booksData) {
    if (!booksGrid) return;

    if (filteredBooks.length === 0) {
      booksGrid.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; color: var(--muted-blue);">Buku tidak ditemukan</p>';
      return;
    }

    booksGrid.innerHTML = filteredBooks.map(book => `
      <div class="book-card">
        <div class="book-card-img">
          <span>${book.title.substring(0, 10)}...</span>
        </div>
        <div class="book-card-content">
          <h3>${book.title}</h3>
          <div class="author">${book.author}</div>
          <div class="availability ${book.stock > 0 ? 'available' : 'unavailable'}">
            ${book.stock > 0 ? 'Tersedia' : 'Tidak Tersedia'}
          </div>
        </div>
      </div>
    `).join('');
  }

  // Filter pencarian
  function filterBooks(searchTerm) {
    const term = searchTerm.toLowerCase().trim();
    return booksData.filter(book => 
      book.title.toLowerCase().includes(term) || 
      book.author.toLowerCase().includes(term)
    );
  }

  // Event listener search
  if (bookSearch && booksGrid) {
    bookSearch.addEventListener('input', function(e) {
      const filtered = filterBooks(e.target.value);
      renderBooks(filtered);
    });

  // Render awal
  renderBooks();
}

});

// ========== Navigasi ke Katalog & Usulan Buku ==========
function navigateTo(section) {
  const sections = {
    'katalog': '#collection',
    'usulan': '#request'
  };

  const targetId = sections[section];
  if (targetId) {
    const targetElement = document.querySelector(targetId);
    if (targetElement) {
      targetElement.scrollIntoView({ behavior: 'smooth' });
    }
  }
}

// ========== Animasi Statistik Count-Up ==========
function animateStats() {
  const statNumbers = document.querySelectorAll('.stat-number');

  statNumbers.forEach(stat => {
    const target = parseInt(stat.getAttribute('data-target'));
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;

    const updateStat = () => {
      current += step;
      if (current < target) {
        stat.textContent = Math.floor(current);
        requestAnimationFrame(updateStat);
      } else {
        stat.textContent = target;
      }
    };

    // Mulai animasi saat element terlihat
    const observer = new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting) {
        updateStat();
        observer.disconnect();
      }
    });

    observer.observe(stat);
  });
}

// Jalankan animasi statistik saat halaman dimuat
animateStats();