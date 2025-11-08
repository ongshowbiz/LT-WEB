SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

CREATE TABLE IF NOT EXISTS Admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,             
    admin_name VARCHAR(80) UNIQUE NOT NULL,                
    password VARCHAR(255) NOT NULL,                      
    email VARCHAR(100) UNIQUE NOT NULL,                  
    full_name VARCHAR(100) NULL,                         
    phone VARCHAR(20) NULL,                                  
    status ENUM('active','inactive') DEFAULT 'active',  
    last_login DATETIME NULL,                            
    last_ip VARCHAR(45) NULL,                            
    admin_agent TEXT NULL,                                
    note TEXT NULL,                                      
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,        
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP                      
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Product_types(
    product_type_id INT AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT NULL,
    status ENUM ('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS Products(
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR (100) NOT NULL,
    product_type_id INT,
    product_size VARCHAR (50),
    brand VARCHAR(100),
    reorder_level INT DEFAULT 0,
    description TEXT,
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    quantity INT DEFAULT 0 CHECK (quantity >= 0),
    FOREIGN KEY (product_type_id) REFERENCES Product_types (product_type_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Suppliers(
    supplier_id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(255) NOT NULL,
    supplier_address VARCHAR (255),
    supplier_email VARCHAR (100),
    payment_terms VARCHAR(50),
    status ENUM('active','paused','terminated') DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Supplier_phone(
    supplier_id INT,
    supplier_phone VARCHAR(20),
    PRIMARY KEY (supplier_id, supplier_phone),
    FOREIGN KEY (supplier_id) REFERENCES Suppliers(supplier_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Warehouses(
    warehouse_id INT AUTO_INCREMENT PRIMARY KEY,
    warehouse_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    warehouse_address VARCHAR(255),
    warehouse_phone VARCHAR(20),
    status ENUM('active','paused','terminated') DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS SupplyPlan(
    supplyplan_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    supplyplan_date DATE,
    quantity INT,
    status ENUM('planned','in_progress','completed','cancelled') DEFAULT 'planned',
    FOREIGN KEY (product_id) REFERENCES Products(product_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Customers(
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_fullname VARCHAR(255) NOT NULL,
    customer_password VARCHAR (255) NOT NULL,
    customer_email VARCHAR(50) UNIQUE,
    customer_phone VARCHAR(20) NOT NULL,
    review TEXT,
    customer_address VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Orders(
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE,
    order_total DECIMAL(10,2) DEFAULT 0,
    order_status ENUM('confirmed','processing', 'delivered','completed', 'cancelled', 'returned', 'refunded') DEFAULT 'confirmed',
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Order_Items(
    o_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1 CHECK (quantity > 0),
    price DECIMAL(10,2) DEFAULT 0 CHECK (price >= 0),
    notes TEXT,
    FOREIGN KEY(order_id) REFERENCES Orders(order_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY(product_id) REFERENCES Products(product_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Purchase(
    purchase_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT NOT NULL,
    admin_id INT NOT NULL,
    supplyplan_id INT,
    purchase_date DATE NOT NULL,
    brand VARCHAR(100),
    total DECIMAL(12,2) DEFAULT 0,
    purchase_status ENUM ('complete', 'incomplete') DEFAULT 'incomplete',
    FOREIGN KEY(supplier_id) REFERENCES Suppliers(supplier_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY(admin_id) REFERENCES Admin(admin_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY(supplyplan_id) REFERENCES SupplyPlan(supplyplan_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Purchase_Items(
    p_item_id INT AUTO_INCREMENT PRIMARY KEY,
    purchase_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1 CHECK (quantity > 0),
    price DECIMAL(10,2) DEFAULT 0 CHECK (price >= 0),
    FOREIGN KEY(purchase_id) REFERENCES Purchase(purchase_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY(product_id) REFERENCES Products(product_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Stored(
    warehouse_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 0 CHECK (quantity >= 0),
    PRIMARY KEY (warehouse_id, product_id),
    FOREIGN KEY (warehouse_id) REFERENCES Warehouses(warehouse_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES Products(product_id) ON DELETE RESTRICT ON UPDATE CASCADE
)ENGINE = InnoDB;