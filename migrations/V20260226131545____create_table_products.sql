CREATE TABLE products(
    id BINARY(16) PRIMARY KEY NOT NULL,
    product CHAR(35) NOT NULL,
    price DECIMAL NOT NULL,
    stock INT NOT NULL,
    provider CHAR(35) NOT NULL
);

/** ROLLBACK_START
    DROP TABLE products;
ROLLBACK_END*/