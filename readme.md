# 2‑Tier Architecture LAMP Web Application on AWS (EC2 + MariaDB)

This project demonstrates how to deploy a **2‑Tier Web Application** on AWS using:

- **Web Tier:** EC2 with Apache + PHP (LAMP Stack)
- **Database Tier:** EC2 with MariaDB (MySQL)
- **Communication:** Web EC2 connects to DB EC2 using **Private IP**
- **Result:** A simple Employee Management web page that fetches data from the database

---

           +-----------------------+
           |      User (Browser)   |
           +-----------------------+
                     |
                     v
      [Public IP] +---------------------------+
                  |  Web EC2 Instance         |
                  |  (Apache + PHP)           |
                  +---------------------------+
                     |
           [Private IP Connection]
                     v
          +-----------------------------+
          |   DB EC2 Instance           |
          |   (MariaDB, Private Subnet) |
          +-----------------------------+



- Web EC2: Handles frontend and application logic
- DB EC2: Stores all employee data
- Communication between tiers is **secure via private IP**

---

## **AWS Services Used**

- **Amazon EC2** (2 instances)
  - Web EC2: Apache + PHP
  - DB EC2: MariaDB (MySQL)
- **Security Groups** for firewall rules
- **VPC & Private IPs** for internal communication

---

## **Step‑by‑Step Setup**

### **1️⃣ Launch 2 EC2 Instances**

- **Amazon Linux 2** (t2.micro – Free Tier)
- **Web EC2:** For Apache + PHP
- **DB EC2:** For MariaDB
- Allow inbound rules:
  - Web EC2: `80 (HTTP)`, `22 (SSH)`
  - DB EC2: `3306 (MySQL)` (from Web EC2 SG or 0.0.0.0/0 for testing)

---

### **2️⃣ Configure DB EC2 (MariaDB)**

#### **Install MariaDB**
```bash
sudo yum install -y mariadb105-server
sudo systemctl enable mariadb
sudo systemctl start mariadb

Set Root Password & Secure MySQL
```
```bash
sudo mysql_secure_installation
Set password: root
```
Remove anonymous users: Yes

Disallow remote root login: Yes
sudo mysql_secure_installation

#### Allow Remote Connections
Edit MariaDB config:

```bash
sudo nano /etc/my.cnf.d/mariadb-server.cnf
```
Uncomment / add:
```bash
bind-address=0.0.0.0
```
#### Restart:

bash
Copy
```bash
sudo systemctl restart mariadb
sudo ss -tulnp | grep 3306
```
---
### **3️⃣ Create Database and App User**

Login:

```bash
mysql -u root -p
```

Inside MySQL:

```sql
CREATE DATABASE employee_db;
CREATE USER 'appuser'@'%' IDENTIFIED BY 'AppUserPass123';
GRANT ALL PRIVILEGES ON employee_db.* TO 'appuser'@'%';
FLUSH PRIVILEGES;
EXIT;
```
---
### **4️⃣ Configure Web EC2 (Apache + PHP)**

Install LAMP Stack
```bash
sudo yum install -y httpd php php-mysqli php-mbstring mariadb105
sudo systemctl enable httpd
sudo systemctl start httpd
Create config.php
```
#### **Create**  config.php
```bash
sudo nano /var/www/html/config.php
```
### Add php file that i have already given
---
### **5️⃣ Test DB Connection from Web EC2**
```bash
mysql -h <DB-Private-IP> -u appuser -p
```
In browser:

```bash
http://<Web-EC2-Public-IP>/config.php
```
✅ Shows Connected successfully!

---
---
### 6️⃣ **Demo Web Page**
Create table in DB:

**I have already given employee_db.sql**

**Create** ***index.php:***

```bash
sudo nano /var/www/html/index.php
```
**I have already given ****INDEX.PHP*****
***Visit:***

```BASH
http://<Web-EC2-Public-IP>/index.php
```
✅ Employee list will appear in browser
### Sample Output
```nginx
Connected successfully!
```
| ID | Name    | Role      |
| -- | ------- | --------- |
| 1  | Alice   | Developer |
| 2  | Bob     | Designer  |
| 3  | Charlie | Manager   |

 --- 
**Author:** Nitin Gavali   
**Date:** August 2025

