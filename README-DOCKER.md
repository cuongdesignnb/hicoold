# HICO PHP Website - Docker Setup

## Cài đặt và chạy

### 1. Yêu cầu hệ thống

- Docker Desktop
- Docker Compose

### 2. Cài đặt và chạy

```bash
# Clone/Copy source code vào thư mục
cd d:\Hico

# Build và chạy containers
docker-compose up -d --build

# Hoặc chạy mà không build lại
docker-compose up -d
```

### 3. Truy cập ứng dụng

- **Website chính**: http://localhost:8947
- **PHPMyAdmin**: http://localhost:8948
- **MySQL**: localhost:3347

### 4. Thông tin database

- **Host**: hico-mysql (internal) hoặc localhost:3347 (external)
- **Database**: hico_database
- **Username**: hico_user
- **Password**: hico_password_2024
- **Root Password**: hico_root_password_2024

### 5. Các lệnh Docker hữu ích

```bash
# Xem logs
docker-compose logs -f

# Xem logs của service cụ thể
docker-compose logs -f hico-web
docker-compose logs -f hico-mysql

# Dừng containers
docker-compose down

# Dừng và xóa volumes (xóa data)
docker-compose down -v

# Vào container PHP để debug
docker exec -it hico-web-app bash

# Vào MySQL container
docker exec -it hico-mysql-db mysql -u hico_user -p

# Restart services
docker-compose restart

# Rebuild container
docker-compose up -d --build --force-recreate
```

### 6. Cấu trúc files Docker

```
d:\Hico\
├── Dockerfile                  # PHP container config
├── docker-compose.yml         # Services orchestration
├── .env                       # Environment variables
├── .dockerignore             # Files to ignore
├── docker/
│   └── mysql-config.cnf      # MySQL configuration
├── dashboard/lib/
│   └── config-docker.php     # Database config cho Docker
└── agntqhodhosting_sim4gclone.sql  # Database schema
```

### 7. Troubleshooting

**Lỗi port đã được sử dụng:**

```bash
# Thay đổi port trong docker-compose.yml
# Ví dụ: "8947:80" -> "8949:80"
```

**Lỗi database connection:**

```bash
# Check MySQL container status
docker-compose ps
docker-compose logs hico-mysql

# Test connection
docker exec -it hico-mysql-db mysql -u hico_user -p
```

**Reset database:**

```bash
# Dừng containers và xóa volumes
docker-compose down -v

# Chạy lại
docker-compose up -d
```

### 8. Development

**Sửa code:**

- Code được mount qua volumes, sửa trực tiếp trên host sẽ có hiệu lực ngay lập tức
- Không cần rebuild container khi sửa PHP code

**Cập nhật database:**

- Sửa file `agntqhodhosting_sim4gclone.sql`
- Reset containers để import lại: `docker-compose down -v && docker-compose up -d`

### 9. Production Notes

**Security:**

- Thay đổi passwords trong `.env`
- Disable PHPMyAdmin service trong production
- Sử dụng secrets thay vì environment variables

**Performance:**

- Adjust MySQL memory settings trong `docker/mysql-config.cnf`
- Configure PHP memory limit trong Dockerfile
- Set up reverse proxy (nginx) nếu cần

### 10. Backup & Restore

**Backup database:**

```bash
docker exec hico-mysql-db mysqldump -u hico_user -p hico_database > backup.sql
```

**Restore database:**

```bash
docker exec -i hico-mysql-db mysql -u hico_user -p hico_database < backup.sql
```
