## How to run this app?

1. Clone this repo to your web server's folder.
2. Configure the .env file with yours
3. Hashing new password using terminal:
```bash
php -r "echo password_hash('YourPassword123', PASSWORD_DEFAULT);"
```
4. Create new user using MySQL:
```bash
INSERT INTO users (username, `password`) VALUES
('username', '$2y$10$s4eEwOCYcHLmA6PHSOZqo.XKZqd2/9Sy/ksd/CA19fyjXeNAFT3zu')
```
5. Access your project in the website.

## Thank you so much 
.................................................................................................
## Author: Alwan Aditia