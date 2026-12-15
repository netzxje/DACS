-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th4 18, 2025 lúc 10:32 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `websitedulich`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bills`
--

CREATE TABLE `bills` (
  `ID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `tourID` int(11) DEFAULT NULL,
  `SDT` bigint(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bills`
--

INSERT INTO `bills` (`ID`, `userID`, `tourID`, `SDT`, `email`, `date`, `price`, `quantity`, `status`) VALUES
(1, 37, 28, NULL, 'asdf@gmail.com', '2024-11-24', 1142900.00, 1, 1),
(5, 37, 4, 935442258, 'asdf@gmail.com', '2024-11-28', 1142900.00, 1, 2),
(6, 37, 65, 935442258, 'asdf@gmail.com', '2024-11-28', 34532452.00, 1, 2),
(7, 37, 65, 935442258, 'asdf@gmail.com', '2024-11-28', 34532452.00, 1, 1),
(8, 37, 65, 935442258, 'asdf@gmail.com', '2024-11-28', 34532452.00, 1, 2),
(9, 37, 13, 935442258, 'asdf@gmail.com', '2024-11-28', 840000.00, 1, 1),
(13, 36, 5, 935442258, 'nguyenphk.23itb@vku.udn.vn', '2024-12-23', 1142900.00, 1, 2),
(20, 36, 5, 935442258, 'nguyenphk.23itb@vku.udn.vn', '2024-12-24', 16000600.00, 1, 2),
(21, 36, 5, 935442258, 'nguyenphk.23itb@vku.udn.vn', '2024-12-24', 13714800.00, 12, 1),
(22, 36, 6, 935442258, 'nguyenphk.23itb@vku.udn.vn', '2024-12-24', 27527500.00, 7, 1),
(23, 37, 4, 935442258, 'asdf@gmail.com', '2024-12-25', 8000300.00, 7, 1),
(24, 36, 5, 935442258, 'nguyenphk.23itb@vku.udn.vn', '2025-03-28', 1142900.00, 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `categoryID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`categoryID`, `name`) VALUES
(1, 'Bà Nà Hills'),
(2, 'Bán đảo Sơn Trà'),
(3, 'Ngũ Hành Sơn'),
(4, 'Núi Thần Tài'),
(5, 'Hội An');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact`
--

CREATE TABLE `contact` (
  `ID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `SDT` varchar(15) DEFAULT NULL,
  `content` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ho` varchar(50) NOT NULL,
  `ten` varchar(50) NOT NULL,
  `SDT` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `tourID` int(11) DEFAULT NULL,
  `userID` int(11) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `content` text DEFAULT NULL,
  `categoryID` int(11) DEFAULT NULL,
  `rate` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `feedback`
--

INSERT INTO `feedback` (`id`, `tourID`, `userID`, `date`, `content`, `categoryID`, `rate`) VALUES
(1, 9, 42, '2024-11-25 11:59:58', 'Hành trình tốt. Xe bán tải gọn gàng. Hướng dẫn viên du lịch, ông Chai, rất lôi cuốn, xen vào đó là những câu chuyện cười. Anh ấy đã cố gắng hết sức để tập hợp và phân nhóm mọi người, nhưng mỗi nhóm nên làm theo hướng dẫn và đi cùng nhóm. Món quà lưu niệm của anh vào cuối chuyến đi thật bất ngờ. Nhìn chung, đáng đồng tiền bát gạo.', 1, 5),
(2, 5, 37, '2024-12-22 08:12:58', 'Những ngọn đồi thật tuyệt vời! Có quá nhiều việc phải làm trong thời gian ngắn như vậy. Nơi tuyệt vời và cũng đáng để ghé thăm. Chúng tôi đã đặt một chuyến du lịch riêng với hy vọng tối đa hóa thời gian cho 3 đứa con của mình. Có vẻ hơi vội vã khi vượt qua mọi thứ nhưng nơi này quá lớn nên phải mất một thời gian để đi lại. Thật không may, hướng dẫn của chúng tôi không thú vị như chúng tôi mong đợi. Có lẽ việc đặt phòng cần hiển thị độ tuổi của khách vì cô ấy dự kiến sẽ có 4 người lớn và 1 trẻ em thay vì 2 người lớn và 3 trẻ em. Hướng dẫn của chúng tôi không quá hướng ngoại và không cung cấp nhiều chi tiết khi chúng tôi hỏi các lựa chọn của chúng tôi là gì. Chúng tôi hy vọng cô ấy sẽ có thêm thông tin dựa trên kinh nghiệm của mình nhưng dường như cô ấy còn thiếu kiến thức. Tốt hơn hết là chúng ta nên đi tham quan theo nhóm nhỏ và được tự mình đi dạo xung quanh. Chúng tôi đã chọn mua bữa trưa cho riêng mình và đây là một lựa chọn tốt cho chúng tôi vì chúng tôi không cần tiệc buffet. Việc chuyển giao tư nhân cũng tốt nhưng một phương tiện chung cũng sẽ ổn ở Đà Nẵng. Nếu bạn chưa quyết định tham gia một chuyến du lịch riêng, tôi sẽ khuyên bạn nên đi cùng một nhóm nhỏ. Dù sao đi nữa, chuyến thăm thật tuyệt vời và bọn trẻ đã vui vẻ và chúng tôi đã thấy những gì chúng tôi muốn thấy.\r\nĐánh giá cho: Tour Ngày Sun World Bà Nà HillsNgười dùng TRAVELS Đăng 7 ngày trướcHướng dẫn viên Long của chúng tôi thật tuyệt vời, anh ấy có kinh nghiệm và đưa chúng tôi di chuyển để tránh đám đông. Hành trình thực sự có giá trị đồng tiền. Giải thích dài dòng và lập kế hoạch vượt xa sự mong đợi của chúng tôi! Nhóm 9 người của chúng tôi thực sự thích thú. Cảm ơnĐánh giá cho: Tour Bà Nà Hills 1 Ngày Từ Đà NẵngCleopatra ****** Đăng 58 ngày trướcBà Nà Hills đẹp mê hồn. Nơi này rất rộng lớn và là một nơi huyền diệu như Disneyland và tôi thực sự đã yêu. Tôi không nghĩ chúng tôi đã khám phá mọi nơi vì chúng tôi chỉ dành một ngày. Lời khuyên của mình là nên đi xe riêng để có nhiều thời gian rảnh. Phong cảnh rất đẹp và may mắn là thời tiết tốt nên chúng tôi đã chụp được rất nhiều ảnh. Chắc chắn đáng để ghé thăm và rất khuyến khích khi bạn ghé thăm Đà Nẵng.\r\nĐánh giá cho:Private Check-out Tour:Bà Nà Hills,Da Nang Airport Drop-offNgười dùng TRAVELS Đăng 40 ngày trướcBuổi sáng đón khách suôn sẻ,không cần lo lắng về hành lý, ra vào thuận tiện vì tôi đã nhận được vé điện tử đi Bà Nà Hills,dịch vụ mát-xa tốt, bữa tối là bữa ăn Việt Nam tự nấu và tôi cũng rất thích bia.\r\n\r\nXu hướng', 1, 4),
(3, 5, 45, '2024-12-22 08:13:06', 'Hướng dẫn viên Long của chúng tôi thật tuyệt vời, anh ấy có kinh nghiệm và đưa chúng tôi di chuyển để tránh đám đông. Hành trình thực sự có giá trị đồng tiền. Giải thích dài dòng và lập kế hoạch vượt xa sự mong đợi của chúng tôi! Nhóm 9 người của chúng tôi thực sự thích thú. Cảm ơn', 1, 4),
(4, 4, 39, '2024-12-22 08:13:31', 'Bà Nà Hills đẹp mê hồn. Nơi này rất rộng lớn và là một nơi huyền diệu như Disneyland và tôi thực sự đã yêu. Tôi không nghĩ chúng tôi đã khám phá mọi nơi vì chúng tôi chỉ dành một ngày. Lời khuyên của mình là nên đi xe riêng để có nhiều thời gian rảnh. Phong cảnh rất đẹp và may mắn là thời tiết tốt nên chúng tôi đã chụp được rất nhiều ảnh. Chắc chắn đáng để ghé thăm và rất khuyến khích khi bạn ghé thăm Đà Nẵng.', 1, 3),
(5, 12, 39, '2024-12-22 08:34:43', 'Buổi sáng đón khách suôn sẻ,không cần lo lắng về hành lý, ra vào thuận tiện vì tôi đã nhận được vé điện tử đi Bà Nà Hills,dịch vụ mát-xa tốt, bữa tối là bữa ăn Việt Nam tự nấu và tôi cũng rất thích bia.', 1, 5),
(6, 39, 37, '2024-12-22 08:34:57', 'Hành trình tốt. Xe bán tải gọn gàng. Hướng dẫn viên du lịch, ông Chai, rất lôi cuốn, xen vào đó là những câu chuyện cười. Anh ấy đã cố gắng hết sức để tập hợp và phân nhóm mọi người, nhưng mỗi nhóm nên làm theo hướng dẫn và đi cùng nhóm. Món quà lưu niệm của anh vào cuối chuyến đi thật bất ngờ. Nhìn chung, đáng đồng tiền bát gạo.', 2, 5),
(7, 33, 38, '2024-12-22 08:35:04', 'Những ngọn đồi thật tuyệt vời! Có quá nhiều việc phải làm trong thời gian ngắn như vậy. Nơi tuyệt vời và cũng đáng để ghé thăm. Chúng tôi đã đặt một chuyến du lịch riêng với hy vọng tối đa hóa thời gian cho 3 đứa con của mình. Có vẻ hơi vội vã khi vượt qua mọi thứ nhưng nơi này quá lớn nên phải mất một thời gian để đi lại. Thật không may, hướng dẫn của chúng tôi không thú vị như chúng tôi mong đợi. Có lẽ việc đặt phòng cần hiển thị độ tuổi của khách vì cô ấy dự kiến sẽ có 4 người lớn và 1 trẻ em thay vì 2 người lớn và 3 trẻ em. Hướng dẫn của chúng tôi không quá hướng ngoại và không cung cấp nhiều chi tiết khi chúng tôi hỏi các lựa chọn của chúng tôi là gì. Chúng tôi hy vọng cô ấy sẽ có thêm thông tin dựa trên kinh nghiệm của mình nhưng dường như cô ấy còn thiếu kiến thức. Tốt hơn hết là chúng ta nên đi tham quan theo nhóm nhỏ và được tự mình đi dạo xung quanh. Chúng tôi đã chọn mua bữa trưa cho riêng mình và đây là một lựa chọn tốt cho chúng tôi vì chúng tôi không cần tiệc buffet. Việc chuyển giao tư nhân cũng tốt nhưng một phương tiện chung cũng sẽ ổn ở Đà Nẵng. Nếu bạn chưa quyết định tham gia một chuyến du lịch riêng, tôi sẽ khuyên bạn nên đi cùng một nhóm nhỏ. Dù sao đi nữa, chuyến thăm thật tuyệt vời và bọn trẻ đã vui vẻ và chúng tôi đã thấy những gì chúng tôi muốn thấy.', 2, 5),
(8, 29, 37, '2024-12-22 08:35:03', 'Hướng dẫn viên Long của chúng tôi thật tuyệt vời, anh ấy có kinh nghiệm và đưa chúng tôi di chuyển để tránh đám đông. Hành trình thực sự có giá trị đồng tiền. Giải thích dài dòng và lập kế hoạch vượt xa sự mong đợi của chúng tôi! Nhóm 9 người của chúng tôi thực sự thích thú. Cảm ơn', 2, 5),
(9, 29, 41, '2024-12-22 08:35:01', 'Bán Đảo Sơn Trà đẹp mê hồn. Nơi này rất rộng lớn và là một nơi huyền diệu như Disneyland và tôi thực sự đã yêu. Tôi không nghĩ chúng tôi đã khám phá mọi nơi vì chúng tôi chỉ dành một ngày. Lời khuyên của mình là nên đi xe riêng để có nhiều thời gian rảnh. Phong cảnh rất đẹp và may mắn là thời tiết tốt nên chúng tôi đã chụp được rất nhiều ảnh. Chắc chắn đáng để ghé thăm và rất khuyến khích khi bạn ghé thăm Đà Nẵng.\r\n', 2, 5),
(10, 31, 38, '2024-12-22 08:35:00', 'Buổi sáng đón khách suôn sẻ,không cần lo lắng về hành lý, ra vào thuận tiện vì tôi đã nhận được vé điện tử đi Bà Nà Hills,dịch vụ mát-xa tốt, bữa tối là bữa ăn Việt Nam tự nấu và tôi cũng rất thích bia.\r\n', 2, 5),
(11, 50, 39, '2024-12-22 08:35:06', 'Hành trình tốt. Xe bán tải gọn gàng. Hướng dẫn viên du lịch, ông Chai, rất lôi cuốn, xen vào đó là những câu chuyện cười. Anh ấy đã cố gắng hết sức để tập hợp và phân nhóm mọi người, nhưng mỗi nhóm nên làm theo hướng dẫn và đi cùng nhóm. Món quà lưu niệm của anh vào cuối chuyến đi thật bất ngờ. Nhìn chung, đáng đồng tiền bát gạo.', 3, 5),
(13, 55, 38, '2024-12-22 08:35:08', 'Hướng dẫn viên Long của chúng tôi thật tuyệt vời, anh ấy có kinh nghiệm và đưa chúng tôi di chuyển để tránh đám đông. Hành trình thực sự có giá trị đồng tiền. Giải thích dài dòng và lập kế hoạch vượt xa sự mong đợi của chúng tôi! Nhóm 9 người của chúng tôi thực sự thích thú. Cảm ơn', 3, 5),
(14, 53, 37, '2024-12-22 08:35:17', 'Bà Nà Hills đẹp mê hồn. Nơi này rất rộng lớn và là một nơi huyền diệu như Disneyland và tôi thực sự đã yêu. Tôi không nghĩ chúng tôi đã khám phá mọi nơi vì chúng tôi chỉ dành một ngày. Lời khuyên của mình là nên đi xe riêng để có nhiều thời gian rảnh. Phong cảnh rất đẹp và may mắn là thời tiết tốt nên chúng tôi đã chụp được rất nhiều ảnh. Chắc chắn đáng để ghé thăm và rất khuyến khích khi bạn ghé thăm Đà Nẵng.\r\n', 1, 5),
(15, 49, 38, '2024-12-22 08:35:11', 'Buổi sáng đón khách suôn sẻ,không cần lo lắng về hành lý, ra vào thuận tiện vì tôi đã nhận được vé điện tử đi Bà Nà Hills,dịch vụ mát-xa tốt, bữa tối là bữa ăn Việt Nam tự nấu và tôi cũng rất thích bia.\r\n', 3, 5),
(16, 61, 43, '2024-12-22 08:35:22', 'Hành trình tốt. Xe bán tải gọn gàng. Hướng dẫn viên du lịch, ông Chai, rất lôi cuốn, xen vào đó là những câu chuyện cười. Anh ấy đã cố gắng hết sức để tập hợp và phân nhóm mọi người, nhưng mỗi nhóm nên làm theo hướng dẫn và đi cùng nhóm. Món quà lưu niệm của anh vào cuối chuyến đi thật bất ngờ. Nhìn chung, đáng đồng tiền bát gạo.', 4, 5),
(17, 60, 37, '2024-12-22 08:35:25', 'Những ngọn đồi thật tuyệt vời! Có quá nhiều việc phải làm trong thời gian ngắn như vậy. Nơi tuyệt vời và cũng đáng để ghé thăm. Chúng tôi đã đặt một chuyến du lịch riêng với hy vọng tối đa hóa thời gian cho 3 đứa con của mình. Có vẻ hơi vội vã khi vượt qua mọi thứ nhưng nơi này quá lớn nên phải mất một thời gian để đi lại. Thật không may, hướng dẫn của chúng tôi không thú vị như chúng tôi mong đợi. Có lẽ việc đặt phòng cần hiển thị độ tuổi của khách vì cô ấy dự kiến sẽ có 4 người lớn và 1 trẻ em thay vì 2 người lớn và 3 trẻ em. Hướng dẫn của chúng tôi không quá hướng ngoại và không cung cấp nhiều chi tiết khi chúng tôi hỏi các lựa chọn của chúng tôi là gì. Chúng tôi hy vọng cô ấy sẽ có thêm thông tin dựa trên kinh nghiệm của mình nhưng dường như cô ấy còn thiếu kiến thức. Tốt hơn hết là chúng ta nên đi tham quan theo nhóm nhỏ và được tự mình đi dạo xung quanh. Chúng tôi đã chọn mua bữa trưa cho riêng mình và đây là một lựa chọn tốt cho chúng tôi vì chúng tôi không cần tiệc buffet. Việc chuyển giao tư nhân cũng tốt nhưng một phương tiện chung cũng sẽ ổn ở Đà Nẵng. Nếu bạn chưa quyết định tham gia một chuyến du lịch riêng, tôi sẽ khuyên bạn nên đi cùng một nhóm nhỏ. Dù sao đi nữa, chuyến thăm thật tuyệt vời và bọn trẻ đã vui vẻ và chúng tôi đã thấy những gì chúng tôi muốn thấy.\r\n', 4, 5),
(18, 59, 39, '2024-12-22 08:35:26', 'Hướng dẫn viên Long của chúng tôi thật tuyệt vời, anh ấy có kinh nghiệm và đưa chúng tôi di chuyển để tránh đám đông. Hành trình thực sự có giá trị đồng tiền. Giải thích dài dòng và lập kế hoạch vượt xa sự mong đợi của chúng tôi! Nhóm 9 người của chúng tôi thực sự thích thú. Cảm ơn', 4, 5),
(19, 59, 46, '2024-12-22 08:35:31', 'Bà Nà Hills đẹp mê hồn. Nơi này rất rộng lớn và là một nơi huyền diệu như Disneyland và tôi thực sự đã yêu. Tôi không nghĩ chúng tôi đã khám phá mọi nơi vì chúng tôi chỉ dành một ngày. Lời khuyên của mình là nên đi xe riêng để có nhiều thời gian rảnh. Phong cảnh rất đẹp và may mắn là thời tiết tốt nên chúng tôi đã chụp được rất nhiều ảnh. Chắc chắn đáng để ghé thăm và rất khuyến khích khi bạn ghé thăm Đà Nẵng.\r\n', 1, 5),
(20, 62, 43, '2024-12-22 08:35:34', 'Buổi sáng đón khách suôn sẻ,không cần lo lắng về hành lý, ra vào thuận tiện vì tôi đã nhận được vé điện tử đi Bà Nà Hills,dịch vụ mát-xa tốt, bữa tối là bữa ăn Việt Nam tự nấu và tôi cũng rất thích bia.\r\n', 4, 5),
(22, 15, 38, '2024-12-22 08:35:36', 'Hành trình tốt. Xe bán tải gọn gàng. Hướng dẫn viên du lịch, ông Chai, rất lôi cuốn, xen vào đó là những câu chuyện cười. Anh ấy đã cố gắng hết sức để tập hợp và phân nhóm mọi người, nhưng mỗi nhóm nên làm theo hướng dẫn và đi cùng nhóm. Món quà lưu niệm của anh vào cuối chuyến đi thật bất ngờ. Nhìn chung, đáng đồng tiền bát gạo.', 5, 5),
(23, 42, 39, '2024-12-22 08:35:37', 'Hướng dẫn viên Long của chúng tôi thật tuyệt vời, anh ấy có kinh nghiệm và đưa chúng tôi di chuyển để tránh đám đông. Hành trình thực sự có giá trị đồng tiền. Giải thích dài dòng và lập kế hoạch vượt xa sự mong đợi của chúng tôi! Nhóm 9 người của chúng tôi thực sự thích thú. Cảm ơn', 5, 5),
(24, 7, 43, '2024-12-22 08:35:42', 'Bà Nà Hills đẹp mê hồn. Nơi này rất rộng lớn và là một nơi huyền diệu như Disneyland và tôi thực sự đã yêu. Tôi không nghĩ chúng tôi đã khám phá mọi nơi vì chúng tôi chỉ dành một ngày. Lời khuyên của mình là nên đi xe riêng để có nhiều thời gian rảnh. Phong cảnh rất đẹp và may mắn là thời tiết tốt nên chúng tôi đã chụp được rất nhiều ảnh. Chắc chắn đáng để ghé thăm và rất khuyến khích khi bạn ghé thăm Đà Nẵng.\r\n', 1, 5),
(25, 48, 38, '2024-12-22 08:35:44', 'Buổi sáng đón khách suôn sẻ,không cần lo lắng về hành lý, ra vào thuận tiện vì tôi đã nhận được vé điện tử đi Bà Nà Hills,dịch vụ mát-xa tốt, bữa tối là bữa ăn Việt Nam tự nấu và tôi cũng rất thích bia.\r\n', 5, 5),
(39, 65, 37, '2024-11-27 17:00:00', 'okdfsf', 1, 4);

--
-- Bẫy `feedback`
--
DELIMITER $$
CREATE TRIGGER `update_review_count_and_rate` AFTER INSERT ON `feedback` FOR EACH ROW BEGIN
    -- Tăng review_count trong bảng tour
    UPDATE tour
    SET review_count = review_count + 1
    WHERE tourID = NEW.tourID;

    -- Tính lại trung bình rate của tour từ tất cả feedbacks có cùng tourID
    UPDATE tour
    SET rate = (
        SELECT AVG(rate)
        FROM feedback
        WHERE tourID = NEW.tourID
    )
    WHERE tourID = NEW.tourID;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tour`
--

CREATE TABLE `tour` (
  `tourID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `categoryID` int(11) DEFAULT NULL,
  `review_count` int(11) DEFAULT 0,
  `booked_count` int(11) DEFAULT 0,
  `price` int(11) DEFAULT NULL,
  `type1` varchar(50) DEFAULT NULL,
  `type2` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `rate` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tour`
--

INSERT INTO `tour` (`tourID`, `name`, `image_url`, `categoryID`, `review_count`, `booked_count`, `price`, `type1`, `type2`, `description`, `rate`) VALUES
(4, 'Tour ngày tham quan Bà Nà Hills từ Đà Nẵng', 'frontend/img/banahill/cau-vang-ba-na-hills.jpg', 1, 2256, 30005, 1142900, 'Bán chạy', 'Hướng dẫn tiếng việt', '', 3.5),
(5, 'Tour Bà Nà Hills 1 ngày từ Đà Nẵng', 'frontend/img/banahill/cauvangbanahills.jpg', 1, 3590, 40005, 1142900, 'Bán chạy', 'Hướng dẫn tiếng việt', '', 4.5),
(6, 'Tour ngày Sun World Bà Nà Hills', 'frontend/img/banahill/kham-pha-bi-mat-100-nam-tuoi-chua-ke-ve-ba-na-hills-longphutravel-1.jpg', 1, 3181, 30001, 3932500, 'Bán chạy', 'Hướng dẫn tiếng việt', '', 5),
(7, 'Ba Na Hills Sidecar Private Tour from Hoi An', 'frontend/img/banahill/lang-phap-ba-na-hills-nguoc-thoi-gian-ve-chau-au-trung-co-2-2.jpg', 1, 3181, 30000, 1156500, 'Bán chạy', 'Tour riêng', '', 4.5),
(8, 'Tour Ngày Tùy Chọn Tham Quan Bà Nà Hills và Cầu...', 'frontend/img/banahill/sunworld-ba-na-hills-danang-vietnam-entrance-1.jpg', 1, 316, 8000, 722500, 'Bán chạy', 'Hoàn tiền dễ dàng', '', 5),
(9, 'Private Check-out Tour:Ba Na Hills,Da Nang & Air...', 'frontend/img/banahill/golden-bridge-bana-hillsvietnamgoldenbridge-8354.jpg', 1, 200, 200, 1519000, 'Bán chạy', 'Tour riêng', '', 4),
(10, 'Tour Trong Ngày Cao Cấp Cầu Vàng,Bà Nà Hills...', 'frontend/img/banahill/ba-na-1hills.jpg', 1, 459, 5000, 1608400, 'Bán chạy', 'Xác nhận tức thời', '', 5),
(11, 'Ba Na Hills and Golden Bridge Small Group...', 'frontend/img/banahill/banahills2.jpg', 1, 55, 1000, 1759000, 'Bán chạy', 'Tour riêng', '', 4),
(12, 'Tour Ngày Tùy Chỉnh Đi Bà Nà Hill và Cầu Vàng...', 'frontend/img/banahill/banahills3.jpg', 1, 19, 900, 2714800, 'Bán chạy', 'Tour riêng', '', 4.5),
(13, 'Vé Cáp Treo Sun World Ba Na Hills Đà Nẵng', 'frontend/img/banahill/banahills4.png', 1, 23000, 700001, 840000, 'Bán chạy', 'Xác nhận tức thời', '', 4),
(14, 'Trải nghiệm \"Bà Nà By Night\" tại Sun World Ba...', 'frontend/img/banahill/banahills5.jpg', 1, 414, 10000, 840000, 'Bán chạy', 'Tour riêng', '', 5),
(15, '3D2N Da Nang and Hoi An Tour', 'frontend/img/banahill/Bana-Hills.jpg', 1, 1, 1, 4294000, 'Bán chạy', 'Hướng dẫn tiếng việt', '', 5),
(28, 'Tour ngày tham quan Bán Đảo Sơn Trà từ Đà Nẵng', 'frontend/img/bandaosontra/vhfnsq2dr2d2d94smy67.webp', 2, 2251, 30000, 1142900, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 4),
(29, 'Tour Bán Đảo Sơn Trà 1 ngày từ Đà Nẵng', 'frontend/img/bandaosontra/vga6zujzojjapyk2rzyd.webp', 2, 3590, 40002, 1142900, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 4),
(30, 'Half-day Son Tra Penisula Snorkeling & Fishing Tour', 'frontend/img/bandaosontra/uce3uq8s0kwnlv6oukko.webp', 2, 3181, 30000, 3932500, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 4),
(31, 'Vé tham quan Bán Đảo Sơn Trà Đà Nẵng', 'frontend/img/bandaosontra/t8nq4sdopdnwk5lffqpp.webp', 2, 3181, 30000, 1156500, 'Bán chạy', 'Tour riêng', NULL, 4),
(32, 'Tour Ngày Tùy Chọn Tham Quan Bán Đảo Sơn Trà...', 'frontend/img/bandaosontra/po4mg5mmint3rhqt9qc8.webp', 2, 316, 8000, 722500, 'Bán chạy', 'Hoàn tiền dễ dàng', NULL, 4),
(33, 'Private Check-out Tour: Son Tra Peninsula...', 'frontend/img/bandaosontra/nukmbza93ykzeecoxd21.webp', 2, 200, 200, 1519000, 'Bán chạy', 'Tour riêng', NULL, 5),
(34, 'Tour Trong Ngày Cao Cấp Núi Sơn Trà Đà Nẵng...', 'frontend/img/ban-dao-son-tra-3-1024x550.webp', 2, 459, 5000, 1608400, 'Bán chạy', 'Xác nhận tức thời', NULL, 4),
(35, 'Tour hướng dẫn tham quan Bán Đảo Sơn Trà...', 'frontend/img/bandaosontra/nmhfgljirsuyikkmhodl.webp', 2, 53, 1000, 1759000, 'Bán chạy', 'Tour riêng', NULL, 4),
(36, 'Tour tham quan lặn biển Sơn Trà Đà Nẵng', 'frontend/img/bandaosontra/ma2flmh7fal5visbuiy3.webp', 2, 19, 900, 2714800, 'Bán chạy', 'Tour riêng', NULL, 4),
(37, 'Vé tham quan Chùa Linh Ứng Bán Đảo Sơn Trà', 'frontend/img/bandaosontra/du-lich-ban-dao-son-tra-da-nang-vietnam-04.jpg', 2, 23000, 700000, 840000, 'Bán chạy', 'Xác nhận tức thời', NULL, 4),
(38, 'Trải nghiệm Bán đảo Sơn Trà Đà Nẵng', 'frontend/img/bandaosontra/1565707949-ban-dao-son-tra.jpg', 2, 414, 10000, 840000, 'Bán chạy', 'Tour riêng', NULL, 5),
(39, '3D2N Cắm trại ở Bán Đảo Sơn Trà', 'frontend/img/bandaosontra/095907_son-tra-da-nang.jpg', 2, 50, 50, 4294000, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 5),
(40, 'Tour ngày tham quan Hội An từ Đà Nẵng', 'frontend/img/Hội An/chua-cau-hoi-an-2.jpg', 5, 2251, 30000, 1142900, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 4.5),
(41, 'Tour Hội An 1 ngày từ Đà Nẵng', 'frontend/img/Hội An/dia-diem-du-lich-hoi-an-1.webp', 5, 3590, 40000, 1142900, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 5),
(42, 'Tour ngày Hội An Đà Nẵng', 'frontend/img/Hội An/Phố-Cổ-Hội-An1.jpg', 5, 3181, 30000, 3932500, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 4),
(43, 'Tour tham qua Hội An Đà Nẵng', 'frontend/img/Hội An/shutterstock-492044509_main_1479291993715.jpeg', 5, 3181, 30000, 1156500, 'Bán chạy', 'Tour riêng', NULL, 4),
(44, 'Tour Ngày Tham Quan Ngũ Hành Sơn và Hội An', 'frontend/img/nguhanhson/bbd5fyz0ieyvc30bw9bh (1).webp', 3, 278, 3000, 773591, 'Bán chạy', 'Hoàn tiền dễ dàng', NULL, 5),
(45, 'Tour Đi Bán Đảo Sơn Trà Ngũ Hành Sơn và Hội An', 'frontend/img/nguhanhson/fqztkesssfgmmd6k2fxu.webp', 3, 28, 400, 1337500, 'Tour riêng', 'Xác nhận tức thời', NULL, 4.5),
(46, 'Vé Ngũ Hành Sơn và bảo tàng ký ức điêu khắc Đá', 'frontend/img/nguhanhson/1462862982_lang-nghe-non-nuoc-da-nang-5.jpg', 3, 339, 1000, 2161476, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 4),
(47, 'Tour ngày tham quan Ngũ Hành Sơn', 'frontend/img/nguhanhson/14618056925_ec897d954f_b.jpg', 3, 192, 2000, 437500, 'Bán chạy', 'Hoàn tiền dễ dàng', NULL, 4.5),
(48, 'Tour Trek Ngũ Hành Sơn từ Hội An', 'frontend/img/nguhanhson/Hon Thuy Son_edit (1).jpg', 3, 1091, 10000, 3435357, 'Tour riêng', 'Xác nhận tức thời', NULL, 5),
(49, 'Vé tham quan núi Ngũ Hành Sơn Đà Nẵng', 'frontend/img/nguhanhson/photo-4-1619666214998164457269.webp', 3, 457, 4000, 950000, 'Hướng dẫn tiếng Việt', NULL, NULL, 4),
(50, 'Tour 2N1Đ Ngũ Hành Sơn Đà Nẵng', 'frontend/img/nguhanhson/Hinh-anh-nui-Ngu-Hanh-Son-troi-nhieu-may.jpg', 3, 59, 1000, 4294000, 'Hoàn tiền dễ dàng', NULL, NULL, 4),
(51, 'Tour tham quan bãi biển Non Nước Ngũ Hành Sơn', 'frontend/img/nguhanhson/Bãi-biển-Non-Nước5.jpg', 3, 453, NULL, 400000, 'Bán chạy', 'Hướng dẫn tiếng Việt', NULL, 5),
(52, 'Tour ngày tham quan Vọng Giang Đài Ngũ Hành Sơn', 'frontend/img/nguhanhson/ngu-hanh-son-da-nang...jpg', 3, 200, NULL, 1823500, 'Tour riêng', 'Xác nhận tức thời', NULL, 5),
(53, 'Vé tham quan chùa Tam Thai Ngũ Hành Sơn', 'frontend/img/nguhanhson/tham-quan-chua-linh-ung-non-nuoc-ngu-hanh-son-o-da-nang-h1.jpg', 3, 300, NULL, 1441000, 'Tour riêng', 'Hoàn tiền dễ dàng', NULL, 5),
(54, 'Tour đi làng đá Non Nước Ngũ Hành Sơn Đà Nẵng', 'frontend/img/nguhanhson/EYOyuRdc-lang-da-my-nghe-non-nuoc-2 (2).jpg', 3, 100, NULL, 3265000, 'Hướng dẫn tiếng Việt', NULL, NULL, 5),
(55, 'Tour tham quan động âm phủ Ngũ Hành Sơn', 'frontend/img/nguhanhson/anh-hang-dong-nui-ngu-hanh-son_094938369.jpg', 3, 400, NULL, 359313, 'Tour riêng', 'Xác nhận tức thời', NULL, 5),
(56, 'Tour ngày tham quan Núi thần tài từ Đà Nẵng', 'frontend/img/Núi thần tài/14934312475544 (1).jpg', 4, 2251, 30000, 1142900, 'Bán chạy', 'Hướng dẫn tiếng việt', NULL, 4),
(57, 'Tour Núi thần tài 1 ngày từ Đà Nẵng', 'frontend/img/Núi thần tài/cong-vien-nuoc-nui-than-tai-4.jpg', 4, 3590, 40000, 1142900, 'Bán chạy', 'Hướng dẫn tiếng việt', NULL, 4),
(58, 'Tour du lịch Núi Thần Tài Đà Nẵng 3N2Đ', 'frontend/img/Núi thần tài/14934312475544.jpg', 4, 3181, 30000, 3932500, 'Bán chạy', 'Hướng dẫn tiếng việt', NULL, 4.5),
(59, 'Vé tham quan Núi thần tài Đà Nẵng', 'frontend/img/Núi thần tài/Cong-Vien-Suoi-Khoang-Nong-Nui-Than-Tai-7.jpg', 4, 3181, 30000, 1156500, 'Bán chạy', 'Tour riêng', NULL, 5),
(60, 'Tour Ngày Tùy Chọn Tham Quan Núi thần tài Đà Nẵng', 'frontend/img/Núi thần tài/danang_tam-onsen-nui-than-tai.jpg', 4, 316, 8000, 722500, 'Bán chạy', 'Hoàn tiền dễ dàng', NULL, 4),
(61, 'Private Check-out Thần Tài Moutain', 'frontend/img/Núi thần tài/gia-ve-nui-than-tai-da-nang-2020.1.jpg', 4, 200, NULL, 1519000, 'Bán chạy', 'Tour riêng', NULL, 5),
(62, 'Tour Trong Ngày Cao Cấp Núi thần tài Đà Nẵng', 'frontend/img/Núi thần tài/huyetlongho.jpg', 4, 459, 5000, 1608400, 'Bán chạy', 'Xác nhận tức thời', NULL, 4),
(63, 'Tour hướng dẫn tham quan Núi thần tài', 'frontend/img/Núi thần tài/khach-san-ebisu-nui-than-tai-da-nang.jpg', 4, 53, 1000, 1759000, 'Bán chạy', 'Tour riêng', NULL, 4),
(65, 'Phan hữu khôi nguyênáds', 'frontend/img/676794a0f04ee.jpg', 1, 3, 3, 34532452, '1234', 'sadfasdf', NULL, 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tourist_destination`
--

CREATE TABLE `tourist_destination` (
  `touristID` int(11) NOT NULL,
  `categoryID` int(11) NOT NULL,
  `touristName` varchar(255) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `tourist_destination` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tourist_destination`
--

INSERT INTO `tourist_destination` (`touristID`, `categoryID`, `touristName`, `image_url`, `tourist_destination`) VALUES
(1, 1, 'Chùa Linh Ứng', 'frontend/img/banahill/vuonhoa.jpg', 'Chùa Linh Ứng Bà Nà là một trong ba ngôi chùa Linh Ứng nổi tiếng của thành phố Đà Nẵng hay còn được gọi là “tam giác tâm linh Linh Ứng” cùng với chùa Linh Ứng Ngũ Hành Sơn, chùa Linh...'),
(2, 1, 'Vườn hoa Le Jardin D\'Amour', 'frontend/img/banahill/Le-Jardin-DAmour-Gardens-overview.jpg', 'Vườn hoa Le Jardin D’Amour bao gồm 9 khu vườn gắn với 9 câu chuyện thú vị và mang phong cách kiến trúc độc đáo khác nhau và là một trong những địa điểm du lịch ở Bà Nà hấp dẫn...'),
(3, 1, 'Khu làng Pháp', 'frontend/img/banahill/lang-phap-ba-na-hills-nguoc-thoi-gian-ve-chau-au-trung-co-2-2.jpg', 'Được mệnh danh là “Châu Âu trên đỉnh Bà Nà”, đến khu làng Pháp, bạn sẽ phải trầm trộ kinh ngạc trước kiến trúc mang phong cách châu Âu thế kỉ XIX như tòa nhà cổ kính, lâu đài nguy nga, hàng rào...'),
(4, 1, 'Hầm rượu Debay', 'frontend/img/6748b685abcaf.png', 'Hầm rượu cổ Debay là công trình độc đáo được người Pháp xây dựng từ năm 1923, với mục đích cất giữ các loại rượu, đặc biệt là các loại rượu vang. Hầm rượu đậm chất Pháp...'),
(5, 1, 'Quảng trường Nhật Thực', 'frontend/img/banahill/sun-world-ba-na-hills-quang-truong-nhat-thuc-chinh-thuc-don-khach-tu-14-7-2022-7.jpg', 'Một địa điểm du lịch Bà Nà Hills cũng mới, cũng hot không kém đó chính là Quảng trường Nhật Thực. Đây là nơi kết nối Vương quốc Mặt Trăng với Vương quốc Mặt Trời trên diện tích rộng tới ...'),
(6, 1, 'Cầu Vàng Bà Nà Hills', 'frontend/img/banahill/golden-bridge-bana-hillsvietnamgoldenbridge-8354.jpg', 'Cầu Vàng hay còn gọi là cầu Vàng Đà Nẵng là một trong những công trình kiến trúc tiêu biểu của Việt Nam khiến thế giới phải trầm trồ. Nằm ở độ cao 1400m so với mực nước...'),
(7, 2, 'Chùa Linh Ứng', 'frontend/img/bandaosontra/chùa-linh-ứng.jpg', 'Đây chính là địa điểm du lịch Đà Nẵng nổi tiếng nhất mà bạn có dịp ghé đến đầu tiên nếu xuất phát từ đường Hoàng Sa. Vì nằm gần Bãi Bụt, nên ngôi chùa này còn được gọi là chùa Linh Ứng Bãi Bụt...'),
(8, 2, 'Cây đa Ngàn Năm', 'frontend/img/bandaosontra/1462869700_cay-da-ngan-nam-tuoi-1.jpg', 'Trên đường check in đỉnh Bàn Cờ, bạn sẽ có dịp đi ngang qua vị trí cây đa ngàn năm tuổi rất nổi tiếng ở đây. Không chỉ có tuổi thọ lên đến ngàn năm, cây đa này còn có hình thù kỳ lạ, với nhiều gốc...'),
(9, 2, 'Đỉnh bàn cờ', 'frontend/img/bandaosontra/dinhbanco.jpg', 'Ở trên đỉnh của bán đảo Sơn Trà, có một địa điểm rất thu hút giới trẻ đó chính là đỉnh Bàn Cờ. Ở đây không chỉ nổi tiếng với khung cảnh thiên nhiên hùng vĩ, tựa chốn bồng lai tiên cảnh mà còn xuất...'),
(10, 2, 'Ngọn Hải Đăng Sơn Trà', 'frontend/img/bandaosontra/ngonhaidang.jpg', 'Còn được gọi là hải đăng Tiên Sa, ngọn hải đăng Sơn Trà nằm ở độ cao 223m so với mực nước biển, được biết đến là một trong những ngọn hải đăng cổ đẹp nhất Việt Nam. Được Pháp xây dựng...'),
(11, 2, 'Ghềnh Bàng', 'frontend/img/bandaosontra/ghềnh bàng.jpg', 'Du lịch bán đảo Sơn Trà vốn nổi tiếng với Bãi Bụt, chùa Linh Ứng, đỉnh Bàn Cờ, Bãi Tiên Sa song có một điểm đến vẫn chưa được khai sáng, đó là Ghềnh Bàng. Dù là một địa điểm tuyệt đẹp...'),
(12, 2, 'Hồ Xanh', 'frontend/img/bandaosontra/hoxanhbuctranhsonthuyhuutinhgiualongdanang.webp', 'Nằm gần với vị trí Bãi Bụt có một địa điểm mang tên Hồ Xanh, một địa điểm du lịch Sơn Trà mới nổi lên gần đây. Hồ Xanh là hồ tự nhiên, bao bọc xung quanh nó là những hòn đá lớn nhỏ và cây...'),
(13, 5, 'Chùa Cầu', 'frontend/img/Hội An/chuacau.jpg', 'Chùa Cầu là ngôi chùa được coi như là biểu tượng của Hội An - một biểu tượng đã được nhà nước in lên đồng tiền 200.000 VND. Chiếc cầu do các thương nhân Nhật Bản chung sức xây dựng...'),
(14, 5, 'Hội quán Phúc Kiến', 'frontend/img/Hội An/hoiquanphuckien.jpg', 'Hội quán Phúc Kiến có không gian rộng và sâu nhất, với lối kiến trúc xưa với kiểu \"Nội công ngoại quốc\", và bộ vì kèo tiền điện theo kiểu “Chồng rường giả thủ”, cùng với nhiều bức chạm lộng, chạm nổi...'),
(15, 5, 'VinWonders Nam Hội An', 'frontend/img/Hội An/vinwonder.jpeg', 'ây là quần thể nghỉ dưỡng “All in one – tất cả trong một” đầu tiên được cấp phép xây dựng tại tỉnh Quảng Nam. Khu vui chơi vừa đẹp vừa hấp dẫn với khu nghỉ dưỡng, khu trò chơi, Vinpearl River Safari...'),
(16, 5, 'Rừng dừa Bảy Mẫu', 'frontend/img/Hội An/rungduabaymau.jpg', 'Rừng dừa Bảy Mẫu hay còn có tên gọi khác là rừng dừa Cẩm Thanh, là một trong những địa điểm du lịch ở Hội An không chỉ thu hút khách du lịch trong nước mà còn quốc tế nữa. Sở dĩ nơi đây được gọi như...'),
(17, 5, 'Hội Quán Triều Châu', 'frontend/img/Hội An/hoiquanchieutrau.jpg', 'Hội quán có cái tên vô cùng dân dã là “Chùa ông Bổn”. Hội quán do Hoa kiều bang Triều Châu xây dựng vào năm 1845 và được sử dụng làm nơi sinh hoạt cộng đồng và tín ngưỡng...'),
(18, 5, 'Nhà thờ Tộc Trần', 'frontend/img/hoi-an-1024x615.png', 'Nhà thờ Tộc Trần do một vị quan họ Trần từ Trung Hoa di chuyển về Hội An xây dựng lên vào năm 1802. Ngôi nhà mang đậm dấu ấn cổ xưa với nguyên tắc phong thủy truyền thống giao thoa...'),
(19, 3, 'Thủy Sơn', 'frontend/img/nguhanhson/thuyson.jpg', 'Núi Thủy Sơn cao khoảng 160m và nằm trên một bãi đất rộng đến 15ha theo hướng Đông Bắc. Núi Thủy Sơn còn có tên là núi Tam Thai vì có 3 đỉnh nằm ở 3 tầng, nhìn giống như 3 ngôi sao...'),
(20, 3, 'Mộc Sơn', 'frontend/img/nguhanhson/mocson.jpg', 'Núi Mộc Sơn nằm ở phía Đông Nam Ngũ Hành Sơn, song song với núi Thủy Sơn. Tại núi, du khách sẽ được chiêm ngưỡng khối đá cẩm thạch Bà Quan Âm trắng muốt cực kỳ ấn tượng.'),
(21, 3, 'Kim Sơn', 'frontend/img/nguhanhson/kimson.jpg', 'Ngọn núi Kim Sơn nằm ở phía bắc của hai ngọn Hỏa Sơn. Nhìn từ xa, bạn sẽ thấy núi Kim Sơn như một chiếc chuông khổng lồ nằm úp sấp. Tựa lưng vào núi là ngôi chùa Quan Thế Âm linh thiêng...'),
(22, 3, 'Thổ Sơn', 'frontend/img/nguhanhson/thoson.jpg', 'Thổ Sơn hay còn được biết đến là núi Đá Chồng – ngọn núi thấp nhất và cũng là ngọn núi dài nhất trong quần thể Ngũ Hành Sơn. Nhìn từ xa, núi Thổ Sơn giống như con rồng nằm ngủ trên...'),
(23, 3, 'Chùa Tam Thai', 'frontend/img/nguhanhson/chuatamthai.jpg', 'Chùa Tam Thai là ngôi cổ tự xuất hiện từ đầu thế kỉ XVII, nằm trên ngọn Thủy Sơn. Chùa thờ 4 vị thần: Văn Thù Bồ Tát, Phật A Di Đà, Phật Thích Ca, Quan Thế Âm Bồ Tát.'),
(24, 3, 'Chùa Linh Ứng Ngũ Hành Sơn', 'frontend/img/nguhanhson/chua-linh-ung-11-ngũ-hành-sơn.jpg', 'Chùa Linh Ứng Đà Nẵng Ngũ Hành Sơn là ngôi chùa có rất nhiều bức tượng Phật cổ xưa. Trong khuôn viên chùa là bức tượng Phật trắng muốt cao đến 10m. Tháp xá lợi 7 tầng.'),
(25, 4, 'Dòng sông tình yêu', 'frontend/img/Núi thần tài/dongsongtinhyeu.jpg', 'Dòng sông tình yêu là một trong những điểm du lịch nổi bật tại núi Thần Tài. Đây là dòng suối trong vắt uốn lượn, tạo thành những khúc quanh đầy lãng mạn. Nơi đây trở thành điểm hẹn lý tưởng...'),
(26, 4, 'Huyệt Long Hồ', 'frontend/img/Núi thần tài/huyetlongho.jpg', 'Huyệt Long Hồ được mệnh danh là \"Vịnh Hạ Long thu nhỏ\" với những hòn đá lởm chởm, uốn lượn như rồng quấn quýt trên mặt hồ. Khung cảnh yên tĩnh, thoáng đãng tạo nên một bầu không khí tĩnh lặng....'),
(27, 4, 'Đền thần tài', 'frontend/img/Núi thần tài/denthantai.jpg', 'Đền Thần Tài là một trong những điểm tham quan tâm linh quan trọng tại núi Thần Tài. Đây là nơi thờ phụng vị thần bảo hộ, mang ý nghĩa tâm linh sâu sắc với người dân địa phương...'),
(28, 4, 'Công viên nước', 'frontend/img/Núi thần tài/congviennuoc.jpg', 'Công viên nước tại núi Thần Tài là điểm đến lý tưởng cho gia đình và trẻ em. Nơi đây có nhiều trò chơi nước, như trượt ống, bể bơi, và các hoạt động vui chơi dưới nước sôi động...'),
(29, 4, 'Công viên khủng long', 'frontend/img/Núi thần tài/khunglong.jpg', 'Công viên khủng long là một điểm nhấn độc đáo của núi Thần Tài. Tại đây, du khách sẽ được \"du ngoạn\" trong khu vực trưng bày các mô hình khủng long sống động, mang lại cảm giác như được quay trở về...'),
(30, 1, 'Trứng trường thọ', 'frontend/img/6767966bf3d1c.jpg', 'Trướng Trường Thọ là một khu vực độc đáo tại núi Thần Tài, nơi du khách có thể chiêm ngưỡng những tác phẩm điêu khắc hoành tráng. Các bức tượng, hình ảnh linh vật được chạm trổ cầu kỳ, thể hiện...');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ho` varchar(50) NOT NULL,
  `ten` varchar(50) NOT NULL,
  `sdt` varchar(15) NOT NULL,
  `ma_quyen` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `ho` varchar(255) DEFAULT NULL,
  `ten` varchar(255) DEFAULT NULL,
  `SDT` int(20) DEFAULT NULL,
  `ma_quyen` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `pass`, `email`, `ho`, `ten`, `SDT`, `ma_quyen`) VALUES
(29, 'cdsfasdfaádfgs', '$2y$10$NR9eXcYyrHh8YK1eroj5Mu3891QjgWF0Ozfqx/GdTWPXcA9rgJZGq', 'phannguyennguyen1205@gmail.com', NULL, NULL, NULL, 1),
(36, 'nguyen123', '$2y$12$dNpyNpJU9TYcN1dvtjT/jeN0YK1.5aJUJh9ZhjRwtVoDBsvMaUu06', 'nguyenphk.23itb@vku.udn.vn', 'Phan Hữu', 'Khôi Nguyên', 935442258, 2),
(37, 'nguyentran99', '$2y$12$wIG2OUXRlvr7qbdm5UaTFuCYgFDuiUwve7LuAybsVxtyhX7z7q/yy', 'asdf@gmail.com', 'dsfsdfsdfs', 'Khôi nguyên', 935442258, 1),
(38, 'phamquang68', '$2y$12$YFzsPx8zcARChUn7kf0SYucbgsWSJ.Z6esszD1qxFId/HlccZxA8O', 'gfgfdgs@gmail.com', NULL, NULL, NULL, 1),
(39, 'tranhuynh55', '$2y$12$SplybMKXa1Y1WJjKDUN/Y.vZoP7M7thUGEISCrOAECKzh9/qeIgSC', 'gwegdfgsdfg@gmail.com', NULL, NULL, NULL, 1),
(40, 'letrung75', '$2y$12$KyoO3UFKTRNL8u5u9ArC1.DG//BUojw8k3WoILwbrI24NO9nvcjba', 'aefqwftqrt@gmail.com', NULL, NULL, NULL, 1),
(41, 'nguyenthuy09', '$2y$12$mwWmE8R5Ik2c/EEeCW/SKutILf6tWUxEVPYXMBYuwbpwzx2UCD5m6', 'dfgbre@gmail.com', NULL, NULL, NULL, 1),
(42, 'hoangminh86', '$2y$12$Cw4HTNzZSSioWkIpVoqsaeI/jOdUltnH1Ox.xFdCZK6gQ28SbvMaC', 'hjnghjyth@gmail.com', NULL, NULL, NULL, 1),
(43, 'tranduc12', '$2y$12$qnfw0HqGvlGWTY/VbVS3gOOnwYpd0mFdxgQGzGLcfn1SHTkVI65Yi', 'asdfadsf@gmail.com', NULL, NULL, NULL, 1),
(45, 'phamhung02', '$2y$12$jUnJyQikg8vYOERfTVpfCOBqC.zYbH5jSN3IUw8AzVt3V2tSu6fta', 'nrther@gmail.com', NULL, NULL, NULL, 1),
(46, 'vuongbao19', '$2y$12$YoYUnO1RfiJgwuoRq0TEneoIqCt1oALBXextu1t/1YTD8LpztSpFS', 'ggfhbntr@gmail.com', NULL, NULL, NULL, 1),
(51, 'SDFGSDFGSD', '$2y$12$zGlQZzPKAyJu7leGHSH9R.d/LrhdpjQs0PlugsmvLCPCwpxjxwQPK', 'SDGDFGSDF@FGFDG', NULL, NULL, NULL, 1),
(53, 'nguyenuser', '$2a$10$/pXYKWfoeiWov2xnHGFOoOuYcc/8k9uwsB.nZPMHA45f1MvQxhZYy', 'affsdf@gmail.com', NULL, NULL, NULL, 1),
(54, 'nguyen12345', '25f9e794323b453885f5181f1b624d0b', 'sdfdsdf@gmail.com', NULL, NULL, NULL, 1);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `tourID` (`tourID`);

--
-- Chỉ mục cho bảng `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`categoryID`);

--
-- Chỉ mục cho bảng `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`ID`);

--
-- Chỉ mục cho bảng `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `SDT` (`SDT`);

--
-- Chỉ mục cho bảng `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tourID` (`tourID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `categoryID` (`categoryID`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `tour`
--
ALTER TABLE `tour`
  ADD PRIMARY KEY (`tourID`),
  ADD KEY `fk_category` (`categoryID`);

--
-- Chỉ mục cho bảng `tourist_destination`
--
ALTER TABLE `tourist_destination`
  ADD PRIMARY KEY (`touristID`),
  ADD KEY `categoryID` (`categoryID`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `sdt` (`sdt`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `bills`
--
ALTER TABLE `bills`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `category`
--
ALTER TABLE `category`
  MODIFY `categoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `contact`
--
ALTER TABLE `contact`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `tour`
--
ALTER TABLE `tour`
  MODIFY `tourID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT cho bảng `tourist_destination`
--
ALTER TABLE `tourist_destination`
  MODIFY `touristID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bills`
--
ALTER TABLE `bills`
  ADD CONSTRAINT `bills_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bills_ibfk_2` FOREIGN KEY (`tourID`) REFERENCES `tour` (`tourID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`tourID`) REFERENCES `tour` (`tourID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`userID`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_3` FOREIGN KEY (`categoryID`) REFERENCES `category` (`categoryID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `tour`
--
ALTER TABLE `tour`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`categoryID`) REFERENCES `category` (`categoryID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `tourist_destination`
--
ALTER TABLE `tourist_destination`
  ADD CONSTRAINT `tourist_destination_ibfk_1` FOREIGN KEY (`categoryID`) REFERENCES `category` (`categoryID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
