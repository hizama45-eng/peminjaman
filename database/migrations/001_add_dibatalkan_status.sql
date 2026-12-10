ALTER TABLE peminjaman
MODIFY COLUMN status ENUM(
    'menunggu',
    'disetujui',
    'ditolak',
    'dibatalkan',
    'dipinjam',
    'dikembalikan'
) COLLATE utf8mb4_unicode_ci DEFAULT 'menunggu';
