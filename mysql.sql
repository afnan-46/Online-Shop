
-- Set SQL Mode and Create Database
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS onlineShop;
USE onlineShop;

-- Table: admin
CREATE TABLE admin (
  admin_id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (admin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: products
CREATE TABLE products (
  product_id INT(11) NOT NULL AUTO_INCREMENT,
  image TEXT NOT NULL,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  description VARCHAR(355) NOT NULL,
  category VARCHAR(255) NOT NULL,
  stock INT NOT NULL CHECK (stock >= 0),
  PRIMARY KEY (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: users
CREATE TABLE users (
  user_id INT(11) NOT NULL AUTO_INCREMENT,
  name varchar(250) NOT NULL,
  phone varchar(14) NOT NULL,
  email varchar(250) NOT NULL,
  address varchar(255) NOT NULL,
  timeStamp datetime Not NULL DEFAULT CURRENT_TIMESTAMP,
  username VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: orders
CREATE TABLE orders (
  order_id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11) NOT NULL,
  order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total_amount DECIMAL(10,2) NOT NULL,
  status VARCHAR(50) DEFAULT 'pending',
  PRIMARY KEY (order_id),
  FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: cart
CREATE TABLE cart (
  cart_id INT(11) NOT NULL AUTO_INCREMENT,
  order_id INT(11),
  user_id INT(11) NOT NULL,
  product_id INT(11) NOT NULL,
  product_name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (cart_id),
  FOREIGN KEY (order_id) REFERENCES orders(order_id)
    ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: payment
CREATE TABLE payment (
  payment_id INT(20) NOT NULL AUTO_INCREMENT,
  order_id INT(11) NOT NULL,
  user_id INT(11) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  paid_by VARCHAR(20),
  transaction_id VARCHAR(255),
  payment_medium VARCHAR(20),
  date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (payment_id),
  FOREIGN KEY (order_id) REFERENCES orders(order_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Dummy Products
INSERT INTO `products` (`product_id`, `image`, `name`, `price`, `description`, `category`, `stock`) VALUES
(1, '\"images/foundation.jpg\"', 'Foundation', '100', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'beauty', 11),
(2, '\"images/mascara.png\"', 'Mascara', '70', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'beauty', 16),
(3, '\"images/moisturizer.jpg\"', 'Moestarizer', '150', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'beauty', 10),
(6, '\"images/shoes.jpeg\"', 'Nike', '200', 'Lorem Ipsum is simply dummy text of the prin', 'fashion', 10),
(7, '\"images/Tshirt.jpeg\"', 'T-shirt', '50', 'Short Sleeve T-Shirt | 100% Organic Cotton or 60/40 ', 'Fashion', 11);

-- Dummy users
INSERT INTO `users` (`user_id`, `name`, `phone`, `email`, `address`, `timeStamp`, `username`, `password`) VALUES
(1, 'Mahdi Hasan', '346534785897', 'hasan07mahdi@gmail.com', 'ishwardi, pabna,bangladesh', '2024-04-27 00:00:00', 'mahdi', '2345'),
(2, 'Bobby Hares', '359-116-4715', 'bhares0@vistaprint.com', '620 Service Plaza', '2024-04-27 15:41:37', 'bhares0', 'bhares0'),
(3, 'Jasmin Naire', '873-307-8684', 'jnaire1@google.com.br', '1530 Melrose Point, NYA', '2024-04-27 15:41:37', 'jnaire1', 'jnaire1'),
(6, 'Garald Joutapaitis', '782-783-2896', 'gjoutapaitis2@dell.com', '1781 Ruskin Way', '2024-04-27 15:41:37', 'gjoutapaitis2', 'gjoutapaitis2'),
(7, 'Jozef Gauson', '965-654-4343', 'jgauson3@auda.org.au', '8 Miller Street', '2024-04-27 15:41:37', 'jgauson3', 'jgauson3'),
(8, 'Roobbie Brachell', '270-632-1563', 'rbrachell4@cbslocal.com', '506 Hagan Way', '2024-04-27 15:41:37', 'rbrachell4', 'rbrachell4'),
(9, 'Perren Rendell', '358-154-2035', 'prendell5@angelfire.com', '8 Ryan Road', '2024-04-27 15:41:37', 'prendell5', 'prendell5'),
(10, 'Penelope Hewes', '763-312-4657', 'phewes6@wikispaces.com', '2540 Manufacturers Park', '2024-04-27 15:41:37', 'phewes6', 'phewes6'),
(11, 'Partho Sarker', '3456348654', 'partho@gmail.com', 'bhangura, bangladesh', '2024-04-28 18:57:34', 'partho', '0987');

-- Dummy admin 
INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES ('1', 'zihadi07', '1234');


