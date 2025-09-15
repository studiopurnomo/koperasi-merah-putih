-- Create database and user for the cooperative system
CREATE DATABASE koperasi_db;
CREATE USER koperasi_user WITH PASSWORD 'koperasi123';
GRANT ALL PRIVILEGES ON DATABASE koperasi_db TO koperasi_user;

-- Connect to the database and grant schema privileges
\c koperasi_db;
GRANT ALL ON SCHEMA public TO koperasi_user;
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO koperasi_user;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO koperasi_user;