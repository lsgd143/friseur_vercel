<?php
    require __DIR__ . '/../app/config.php';
    $server = new mysqli('localhost', 'root', ''); $server->set_charset('utf8mb4');
    $server->query("CREATE DATABASE IF NOT EXISTS friseur CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"); $server->close();
    $d = db();
    $d->query("CREATE TABLE IF NOT EXISTS customers (
      id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(120) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
      phone VARCHAR(40) DEFAULT NULL, pass_hash VARCHAR(255) NOT NULL, approved TINYINT(1) NOT NULL DEFAULT 0,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    $d->query("CREATE TABLE IF NOT EXISTS slots (
      id INT AUTO_INCREMENT PRIMARY KEY, slot_date DATE NOT NULL, start_time TIME NOT NULL, end_time TIME NOT NULL,
      UNIQUE KEY u1 (slot_date, start_time, end_time)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    $d->query("CREATE TABLE IF NOT EXISTS bookings (
      id INT AUTO_INCREMENT PRIMARY KEY, slot_id INT NOT NULL, customer_id INT NOT NULL,
      customer_name VARCHAR(120) NOT NULL, phone VARCHAR(40) DEFAULT NULL, email VARCHAR(120) DEFAULT NULL,
      note TEXT, status ENUM('pending','accepted','declined') NOT NULL DEFAULT 'pending', decline_reason VARCHAR(255) DEFAULT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, decided_at TIMESTAMP NULL DEFAULT NULL,
      CONSTRAINT fk_slot FOREIGN KEY (slot_id) REFERENCES slots(id) ON DELETE CASCADE,
      CONSTRAINT fk_cust FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo '<h2>Fertig!</h2><p>DB & Tabellen angelegt. <a href="/friseur/public/index.php">Zur Startseite</a></p>';
