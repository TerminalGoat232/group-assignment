USE susnium_management;
SET NAMES utf8mb4;

INSERT INTO users (
 username, password_hash, allowed_attempts 
) VALUES ( 
  "admin", "$2y$12$hr6hHEAYLdrKFviioHyEDOsMKTI6IG1V1Kf4DO8Gwzz3MNeyfktLW", 5
);
