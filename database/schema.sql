-- Chronopost / Online Parcel Tracker - restored schema
-- Derived from the 2018 submission dump (trackparcel.sql, 2018-10-03, MariaDB 10.1.35).
-- Structure preserved; no historical rows included.

CREATE DATABASE IF NOT EXISTS chronopost_dev
  DEFAULT CHARACTER SET utf8
  COLLATE utf8_general_ci;
USE chronopost_dev;

CREATE TABLE `track_courier` (
  `cid` int(10) NOT NULL COMMENT 'count in delivery',
  `trackID` varchar(20) NOT NULL COMMENT 'tracking number',
  `pShip` varchar(100) NOT NULL COMMENT 'sender name',
  `phoneNo` varchar(12) NOT NULL COMMENT 'phone number',
  `shipAdd` varchar(200) NOT NULL COMMENT 'shipment address',
  `shipEmail` varchar(100) NOT NULL COMMENT 'Sender Email',
  `pReceive` varchar(100) NOT NULL COMMENT 'receiver name',
  `pReceivePhoneNo` varchar(12) NOT NULL COMMENT 'receiver phone number',
  `pReceiveAdd` varchar(200) NOT NULL COMMENT 'receiver address',
  `receiveEmail` varchar(100) NOT NULL COMMENT 'Receiver Email',
  `pType` varchar(40) NOT NULL COMMENT 'type of parcel',
  `pWeight` double NOT NULL COMMENT 'weight of parcel',
  `pInvoiceNo` varchar(20) NOT NULL COMMENT 'invoice no',
  `pQty` int(10) NOT NULL COMMENT 'quantity',
  `pPay` varchar(20) NOT NULL COMMENT 'payment type',
  `pFreight` double NOT NULL COMMENT 'type of freight',
  `pMode` varchar(20) NOT NULL COMMENT 'mode of transport',
  `pDate` varchar(20) NOT NULL COMMENT 'date shipment',
  `pTime` varchar(10) NOT NULL COMMENT 'time shipment',
  `pStatus` varchar(20) NOT NULL COMMENT 'shipment status',
  `pComment` varchar(250) NOT NULL COMMENT 'arbitrary comment',
  `pDelDate` date DEFAULT NULL COMMENT 'delivery date (set when delivered)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='need add more';

CREATE TABLE `track_dispatch` (
  `cid` int(11) NOT NULL COMMENT 'count in delivery',
  `pDispatch` varchar(40) NOT NULL COMMENT 'dispatch name',
  `pDispatchPass` varchar(255) NOT NULL COMMENT 'dispatch''s given password (restored: widened for password_hash())',
  `pDispatchEmail` varchar(100) NOT NULL COMMENT 'dispatch''s email',
  `pDispatchPhone` varchar(12) NOT NULL COMMENT 'dispatch''s phone',
  `pDispatchOffice` varchar(100) NOT NULL COMMENT 'dispatch''s office',
  `pDispatchTransport` varchar(100) NOT NULL COMMENT 'mode transporting parcel'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `track_office` (
  `id` int(10) NOT NULL COMMENT 'identification',
  `officeName` varchar(100) NOT NULL COMMENT 'courier name',
  `pAdd` varchar(230) NOT NULL COMMENT 'courier address',
  `pCity` varchar(100) NOT NULL COMMENT 'courier city',
  `pContact` varchar(20) NOT NULL,
  `pOfficeTime` varchar(100) NOT NULL COMMENT 'time of service',
  `pPersonContact` varchar(100) NOT NULL COMMENT 'person to contact about delivery'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `track_officer` (
  `cid` int(11) NOT NULL COMMENT 'count in delivery',
  `pOfficer` varchar(40) NOT NULL COMMENT 'officer username',
  `pOfficerPass` varchar(255) NOT NULL COMMENT 'officer password (restored: widened for password_hash())',
  `pOfficerAdd` varchar(250) NOT NULL COMMENT 'officer address',
  `pOfficerEmail` varchar(100) NOT NULL COMMENT 'officer email',
  `pOfficerPhone` varchar(12) NOT NULL COMMENT 'officer phone number',
  `pOffice` varchar(100) NOT NULL COMMENT 'officer''s office',
  `regDate` datetime NOT NULL COMMENT 'register date'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='add more data';

CREATE TABLE `track_shipment` (
  `id` int(10) NOT NULL COMMENT 'identification',
  `cid` int(10) NOT NULL COMMENT 'count in delivery',
  `trackID` varchar(20) NOT NULL COMMENT 'tracking number',
  `pLocation` varchar(100) NOT NULL COMMENT 'current location',
  `pStatus` varchar(30) NOT NULL COMMENT 'parcel status',
  `pShipComments` varchar(255) NOT NULL COMMENT 'comments',
  `pShipTime` datetime NOT NULL COMMENT 'shipment time'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='add more data';

CREATE TABLE `track_user` (
  `id` int(3) NOT NULL COMMENT 'identification',
  `userName` varchar(100) NOT NULL COMMENT 'customer''s username',
  `userPass` varchar(255) NOT NULL COMMENT 'customer''s password (restored: widened for password_hash())',
  `userAdd` varchar(250) NOT NULL COMMENT 'customer''s address',
  `userEmail` varchar(100) NOT NULL COMMENT 'customer''s email',
  `userPhone` varchar(14) NOT NULL COMMENT 'customer''s phone no.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE `track_courier`   ADD PRIMARY KEY (`cid`);
ALTER TABLE `track_dispatch`  ADD PRIMARY KEY (`cid`);
ALTER TABLE `track_office`    ADD PRIMARY KEY (`id`);
ALTER TABLE `track_officer`   ADD PRIMARY KEY (`cid`);
ALTER TABLE `track_shipment`  ADD PRIMARY KEY (`id`);
ALTER TABLE `track_user`      ADD PRIMARY KEY (`id`);

ALTER TABLE `track_courier`   MODIFY `cid` int(10) NOT NULL AUTO_INCREMENT COMMENT 'count in delivery';
ALTER TABLE `track_dispatch`  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT COMMENT 'count in delivery';
ALTER TABLE `track_office`    MODIFY `id`  int(10) NOT NULL AUTO_INCREMENT COMMENT 'identification';
ALTER TABLE `track_officer`   MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT COMMENT 'count in delivery';
ALTER TABLE `track_shipment`  MODIFY `id`  int(10) NOT NULL AUTO_INCREMENT COMMENT 'identification';
ALTER TABLE `track_user`      MODIFY `id`  int(3)  NOT NULL AUTO_INCREMENT COMMENT 'identification';
