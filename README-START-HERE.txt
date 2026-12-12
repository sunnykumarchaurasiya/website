ER. SUNNY KUMAR CHAURASIYA — CIVIL ENGINEER PORTFOLIO
====================================================

1) INSTALL
- Extract this folder into: C:\xampp\htdocs\
- The final path should be: C:\xampp\htdocs\sunny-kumar-civil-portfolio\
- Start Apache and MySQL in XAMPP.
- Open phpMyAdmin: http://localhost/phpmyadmin
- Import database/portfolio.sql (it creates sunny_portfolio and the messages table).

2) MYSQL SETTINGS
Open config.php and check:
  DB_HOST = 127.0.0.1
  DB_PORT = 3307  (set 3306 if your MySQL uses 3306)
  DB_NAME = sunny_portfolio
  DB_USER = root
  DB_PASS = your MySQL password (blank by default in many local XAMPP installs)

3) OPEN WEBSITE
http://localhost/sunny-kumar-civil-portfolio/

4) PHOTOS
The engineer portrait and project visuals are already included in assets/images/.
The project visuals are representative portfolio images, not a claim that each is an original site photograph. Replace them with original site photos whenever you have them.

5) ADD YOUR PROJECT VIDEOS
Copy your own MP4 videos into assets/videos/ with these exact filenames:
  project-1.mp4  = Jhalpadevi Cable Car
  project-2.mp4  = Lumbini Cable Car
  project-3.mp4  = ILA Comfort Hotel Renovation
  project-4.mp4  = Super Hewa Hydropower
The Project video buttons will open the corresponding MP4 in a player. If a file is not present, the page explains which file to add.

6) CONTACT
Email: sunnychaurasiya093@gmail.com
Phone: +977 9765570329
WhatsApp: +977 9804236853
Address: Birgunj-16, Parsa, Nepal

The portfolio itself can load even before MySQL is configured. The contact form saves messages to MySQL after the database settings are correct. Email and WhatsApp links work independently.

FILES
- index.php                  Main one-page portfolio
- config.php                 MySQL connection settings
- database/portfolio.sql     Database and contact-message table
- assets/css/style.css       Responsive black/gold design
- assets/js/main.js          Menu, active navigation and project video player
- assets/images/             Engineer portrait and project visuals
- assets/videos/             Put your project MP4 files here
- assets/sunny-kumar-chaurasiya-cv.pdf  CV download
