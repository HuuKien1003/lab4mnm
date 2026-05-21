-- Tạo database books
CREATE DATABASE IF NOT EXISTS books CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE books;

-- Bảng thể loại sách
CREATE TABLE IF NOT EXISTS tblsubject (
    id_subject INT(11) NOT NULL AUTO_INCREMENT,
    name_subject VARCHAR(150) DEFAULT NULL,
    PRIMARY KEY (id_subject)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng nhà xuất bản
CREATE TABLE IF NOT EXISTS tblpublisher (
    id_publisher INT(11) NOT NULL AUTO_INCREMENT,
    name_publisher VARCHAR(150) DEFAULT NULL,
    PRIMARY KEY (id_publisher)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng sách
CREATE TABLE IF NOT EXISTS tblbooks (
    id_book INT(11) NOT NULL AUTO_INCREMENT,
    id_subject INT(11) NOT NULL,
    id_publisher INT(11) DEFAULT NULL,
    name_book VARCHAR(150) DEFAULT NULL,
    price INT DEFAULT NULL,
    images VARCHAR(50) DEFAULT NULL,
    des TEXT DEFAULT NULL,
    PRIMARY KEY (id_book)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bảng tài khoản admin
CREATE TABLE IF NOT EXISTS tblusers (
    id_user INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    pass VARCHAR(200) NOT NULL,
    PRIMARY KEY (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Thêm tài khoản admin mặc định (password: admin123 đã mã hóa MD5)
INSERT INTO tblusers (username, pass) VALUES ('admin', MD5('admin123'));

-- Dữ liệu mẫu chủ đề
INSERT INTO tblsubject (name_subject) VALUES
('Ngoại ngữ'),
('Công nghệ thông tin'),
('Luật'),
('Văn học'),
('Khoa học kỹ thuật');

-- Dữ liệu nhà xuất bản
INSERT INTO tblpublisher (name_publisher) VALUES
('Nhà xuất bản trẻ'),
('NXB Thống kê'),
('Kim Đồng'),
('Đại học Quốc Gia'),
('Văn học nghệ thuật'),
('Văn hóa'),
('Lao động - Xã Hội'),
('Khoa học và Kỹ thuật');

-- Dữ liệu mẫu sách
INSERT INTO tblbooks (id_subject, id_publisher, name_book, price, images, des) VALUES
(2, 1, 'Hướng dẫn tự học Photoshop CS', 50000, 'photoshop.jpg', 'Adobe Photoshop là một trong những phần mềm chuyên nghiệp xử lý ảnh mạnh mẽ và được sử dụng rộng rãi nhất hiện nay.'),
(2, 1, 'Thủ thuật lập trình Visual Basic 6', 65000, 'vb6.jpg', 'Cuốn sách tổng hợp các thủ thuật lập trình Visual Basic 6 giúp bạn nắm vững ngôn ngữ lập trình này.'),
(2, 2, 'Quản lý chiến lược', 100000, 'chienluoc.jpg', 'Sách cung cấp kiến thức toàn diện về quản lý chiến lược trong doanh nghiệp.'),
(2, 2, 'Căn bản về Photoshop CS Tính chỉnh và xử lý màu', 85000, 'photoshop2.jpg', 'Hướng dẫn chi tiết về các kỹ thuật tính chỉnh màu sắc và xử lý hình ảnh chuyên nghiệp.'),
(2, 3, 'Visual Basic 2005 Tập 3 Quyển 2 Lập trình Web', 50000, 'vb2005.jpg', 'Cuốn sách hướng dẫn lập trình web với Visual Basic 2005.'),
(2, 3, 'Oracle', 45000, 'oracle.jpg', 'Giới thiệu toàn diện về hệ quản trị cơ sở dữ liệu Oracle.'),
(2, 4, 'Mạng máy tính và hệ thống bảo mật', 77000, 'mangmaytinh.jpg', 'Cuốn sách cung cấp kiến thức về mạng máy tính và các giải pháp bảo mật.'),
(2, 4, 'Căn bộ quản lý trong sản xuất công nghiệp', 110000, 'sanxuat.jpg', 'Tài liệu chuyên sâu về quản lý sản xuất công nghiệp.'),
(2, 5, 'Quản lý LAN WAN', 100000, 'lanwan.jpg', 'Hướng dẫn quản trị mạng LAN và WAN.'),
(2, 5, 'Lập trình web và cơ sở dữ liệu', 78000, 'laptrinhweb.jpg', 'Cuốn sách toàn diện về lập trình web kết hợp với cơ sở dữ liệu.'),
(5, 6, 'Tài chính tiền tệ', 89000, 'taichinhtiente.jpg', 'Giáo trình tài chính tiền tệ cung cấp kiến thức cơ bản và nâng cao.'),
(1, 7, 'Tiếng Anh giao tiếp cơ bản', 55000, 'tienganh.jpg', 'Sách học tiếng Anh giao tiếp dành cho người mới bắt đầu.');
