-- Chronopost / Online Parcel Tracker - synthetic demonstration data
-- All names, addresses, phones and e-mails are fictional Malaysian test data.
-- Demo logins (bcrypt): admin123 / staff123 / courier123 / customer123

INSERT INTO `track_office` (`id`, `officeName`, `pAdd`, `pCity`, `pContact`, `pOfficeTime`, `pPersonContact`) VALUES
(1, 'Chronopost Kuala Lumpur', 'Jalan Ampang 12, Menara Demo', 'Kuala Lumpur', '0312345678', '9.00am - 6.00pm', 'Aminah Binti Yusof'),
(2, 'Chronopost Putrajaya', 'Presint 9, Blok B Demo', 'Putrajaya', '0387654321', '9.00am - 5.00pm', 'Siti Nur Haliza');

INSERT INTO `track_officer` (`cid`, `pOfficer`, `pOfficerPass`, `pOfficerAdd`, `pOfficerEmail`, `pOfficerPhone`, `pOffice`, `regDate`) VALUES
(1, 'admin', '$2y$12$pIPolN.KsawR..s8vtUm4eWiOmc3U6ZbQo849p61hOuX7q5y8HU4.', 'No 5 Jalan Demo 1, Kuala Lumpur', 'admin@chronopost.example', '0123456789', 'Chronopost Kuala Lumpur', '2018-06-01 09:00:00'),
(2, 'staff', '$2y$12$bvZYUh/nlbOy0rspuplinu.mTSymGrU0nVhEhotuGEehM6896PX9i', 'No 8 Jalan Demo 2, Putrajaya', 'staff@chronopost.example', '0198765432', 'Chronopost Putrajaya', '2018-06-02 10:00:00');

INSERT INTO `track_dispatch` (`cid`, `pDispatch`, `pDispatchPass`, `pDispatchEmail`, `pDispatchPhone`, `pDispatchOffice`, `pDispatchTransport`) VALUES
(1, 'courier', '$2y$12$TvLLkYFkEK03N/TdjQkoTOrvO1cpxTvyC/imWDYG79xSLCcSE.8fO', 'courier@chronopost.example', '0112345678', 'Chronopost Kuala Lumpur', 'Van'),
(2, 'courier2', '$2y$12$TvLLkYFkEK03N/TdjQkoTOrvO1cpxTvyC/imWDYG79xSLCcSE.8fO', 'courier2@chronopost.example', '0112345679', 'Chronopost Putrajaya', 'Motorcycle');

INSERT INTO `track_user` (`id`, `userName`, `userPass`, `userAdd`, `userEmail`, `userPhone`) VALUES
(1, 'customer', '$2y$12$einpzWixysHTmkaBMSPbde/3vmuiTEyAzoUN1jvb/Zt1ZGYxCvtWG', 'No 10 Jalan Pelanggan, Shah Alam', 'customer@example.com', '0133456789'),
(2, 'customer2', '$2y$12$einpzWixysHTmkaBMSPbde/3vmuiTEyAzoUN1jvb/Zt1ZGYxCvtWG', 'No 22 Jalan Pelanggan 2, Klang', 'customer2@example.com', '0133456790');

INSERT INTO `track_courier` (`cid`, `trackID`, `pShip`, `phoneNo`, `shipAdd`, `shipEmail`, `pReceive`, `pReceivePhoneNo`, `pReceiveAdd`, `receiveEmail`, `pType`, `pWeight`, `pInvoiceNo`, `pQty`, `pPay`, `pFreight`, `pMode`, `pDate`, `pTime`, `pStatus`, `pComment`, `pDelDate`) VALUES
(1, 'CP2018DEMO01', 'Kedai Demo Sdn Bhd', '0311112222', 'Jalan Ampang 12, Kuala Lumpur', 'ship@example.com', 'Ahmad Bin Ali', '0121112222', 'No 3 Jalan Penerima, Putrajaya', 'ahmad@example.com', 'Parcel', 1.2, 'INV-DEMO-001', 1, 'Paid', 12.50, 'Road', '01/10/2018', '10.30', 'Delivered', 'Demo parcel delivered', '2018-10-03'),
(2, 'CP2018DEMO02', 'Toko Contoh', '0322223333', 'Presint 9, Putrajaya', 'toko@example.com', 'Lim Mei Ling', '0123334444', 'No 7 Jalan Penerima 2, Kuala Lumpur', 'lim@example.com', 'Documents', 0.3, 'INV-DEMO-002', 2, 'TBB', 8.00, 'Air', '02/10/2018', '14.15', 'In Transit', 'Demo parcel in transit', NULL);

INSERT INTO `track_shipment` (`id`, `cid`, `trackID`, `pLocation`, `pStatus`, `pShipComments`, `pShipTime`) VALUES
(1, 1, 'CP2018DEMO01', 'Kuala Lumpur Hub', 'Picked Up', 'Demo: parcel collected from sender', '2018-10-01 11:00:00'),
(2, 1, 'CP2018DEMO01', 'Putrajaya Office', 'Out for Delivery', 'Demo: assigned to courier', '2018-10-02 09:30:00'),
(3, 1, 'CP2018DEMO01', 'Putrajaya Office', 'Delivered', 'Demo: delivered to receiver', '2018-10-03 15:45:00'),
(4, 2, 'CP2018DEMO02', 'Putrajaya Hub', 'Picked Up', 'Demo: parcel collected from sender', '2018-10-02 15:00:00'),
(5, 2, 'CP2018DEMO02', 'Kuala Lumpur Transit', 'In Transit', 'Demo: on route', '2018-10-03 08:20:00');
