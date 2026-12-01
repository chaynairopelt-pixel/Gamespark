CREATE TABLE IF NOT EXISTS games (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    normalized_title TEXT NOT NULL,
    image TEXT,
    platform TEXT NOT NULL,
    genre TEXT NOT NULL,
    release_year INTEGER NOT NULL CHECK (release_year BETWEEN 1950 AND 2100),
    status TEXT NOT NULL CHECK (status IN ('Wishlist', 'In bezit', 'Speelt nu', 'Uitgespeeld')),
    rating REAL NOT NULL CHECK (rating BETWEEN 1 AND 10),
    description TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE UNIQUE INDEX IF NOT EXISTS games_title_year_unique
    ON games (normalized_title, release_year);

CREATE TABLE IF NOT EXISTS app_meta (
    key TEXT PRIMARY KEY,
    value TEXT NOT NULL
);
