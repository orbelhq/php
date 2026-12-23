-- The same for SQLite and PostgreSQL. On MySQL, `lines` is a reserved word: write it between backquotes.
CREATE TABLE order_rows (
    id CHAR(36) PRIMARY KEY,
    customer VARCHAR(80) NOT NULL,
    status VARCHAR(10) NOT NULL,
    version INTEGER NOT NULL,
    lines TEXT NOT NULL
);
