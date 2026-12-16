<?php
// Request handlers for parcel, office, staff, courier and customer actions.
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/dB.php';
require_once __DIR__ . '/lib3.php';
require_once __DIR__ . '/helper.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Every action except logOut changes state: it must be a POST with a valid CSRF token.
if ($action !== 'logOut') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('This action requires a POST request.');
    }
    csrfCheck();
}

switch ($action) {
    case 'add-cons':
        isStaff();
        addCons();
        break;

    case 'delivered':
        isStaff();
        markDelivered();
        break;

    case 'add-office':
        isUser();
        addNewOffice();
        break;

    case 'add-manager':
        isUser();
        addManager();
        break;

    case 'update-status':
        isStaff();
        updateStatus();
        break;

    case 'change-pass':
        isUser();
        changePass();
        break;

    case 'add-dispatch':
        isUser();
        addDispatch();
        break;

    case 'add-user':
        addUser();
        break;

    case 'logOut':
        logOut();
        break;

}//switch

function addCons()
{
    $Shippername = $_POST['Shippername'];
    $Shipperphone = $_POST['Shipperphone'];
    $Shipperaddress = $_POST['Shipperaddress'];
    $Shipperemail = isset($_POST['Shipperemail']) ? $_POST['Shipperemail'] : '';

    $Receivername = $_POST['Receivername'];
    $Receiverphone = $_POST['Receiverphone'];
    $Receiveraddress = $_POST['Receiveraddress'];
    $Receiveremail = isset($_POST['Receiveremail']) ? $_POST['Receiveremail'] : '';

    $ConsignmentNo = $_POST['ConsignmentNo'];
    $Shiptype = $_POST['Shiptype'];
    $Weight = (float)$_POST['Weight'];
    $Invoiceno = $_POST['Invoiceno'];
    $Qnty = (int)$_POST['Qnty'];

    $Bookingmode = $_POST['Bookingmode'];
    $Totalfreight = (float)$_POST['Totalfreight'];
    $Mode = $_POST['Mode'];

    $Packupdate = $_POST['Packupdate'];
    $Pickuptime = $_POST['Pickuptime'];
    $status = $_POST['status'];
    $Comments = $_POST['Comments'];

    $sql = "INSERT INTO track_courier (trackID, pShip, phoneNo, shipAdd, shipEmail, pReceive, pReceivePhoneNo, pReceiveAdd, receiveEmail, pType, pWeight, pInvoiceNo, pQty, pPay, pFreight, pMode, pDate, pTime, pStatus, pComment)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    dbQuery($sql, array($ConsignmentNo, $Shippername, $Shipperphone, $Shipperaddress, $Shipperemail, $Receivername, $Receiverphone, $Receiveraddress, $Receiveremail, $Shiptype, $Weight, $Invoiceno, $Qnty, $Bookingmode, $Totalfreight, $Mode, $Packupdate, $Pickuptime, $status, $Comments));
    header('Location: courierParcelAddSuccess.php');
}//addCons

function markDelivered()
{
    // POST only: a state change must never happen through a GET link.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('This action requires a POST request.');
    }
    $cid = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $row = dbFetchAssoc(dbQuery("SELECT trackID, pStatus FROM track_courier WHERE cid = ?", array($cid)));
    // The UPDATE is conditional and history is written only when it changed a row,
    // so a duplicate delivery is a no-op and the two writes cannot diverge.
    if ($row && !in_array($row['pStatus'], array('Delivered', 'Completed'), true)) {
        // Both tables are InnoDB: status and history commit together or not at all.
        dbQuery('START TRANSACTION');
        dbQuery("UPDATE track_courier SET pStatus = 'Delivered', pDelDate = NOW() WHERE cid = ? AND pStatus NOT IN ('Delivered', 'Completed')", array($cid));
        if (dbAffectedRows() === 1) {
            $office = isset($_SESSION['office']) ? $_SESSION['office'] : '';
            dbQuery(
                "INSERT INTO track_shipment (cid, trackID, pLocation, pStatus, pShipComments, pShipTime)
                 VALUES (?, ?, ?, 'Delivered', ?, NOW())",
                array($cid, $row['trackID'], $office, 'Marked as delivered by ' . (isset($_SESSION['user_name']) ? $_SESSION['user_name'] : (isset($_SESSION['courier_name']) ? $_SESSION['courier_name'] : 'staff')))
            );
            dbQuery('COMMIT');
        } else {
            dbQuery('ROLLBACK');
        }
    }
    header('Location: deliveredParcelSuccess.php');
}//markDelivered();

function addNewOffice()
{
    $OfficeName = $_POST['OfficeName'];
    $OfficeAddress = $_POST['OfficeAddress'];
    $City = $_POST['City'];
    $PhoneNo = $_POST['PhoneNo'];
    $OfficeTiming = $_POST['OfficeTiming'];
    $ContactPerson = $_POST['ContactPerson'];

    $sql = "INSERT INTO track_office (officeName, pAdd, pCity, pContact, pOfficeTime, pPersonContact)
            VALUES (?, ?, ?, ?, ?, ?)";
    dbQuery($sql, array($OfficeName, $OfficeAddress, $City, $PhoneNo, $OfficeTiming, $ContactPerson));
    header('Location: officeParcelAddSuccess.php');
}//addNewOffice

function addManager()
{
    $ManagerName = $_POST['ManagerName'];
    $Password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $Address = $_POST['Address'];
    $Email = $_POST['Email'];
    $PhoneNo = $_POST['PhoneNo'];
    $OfficeName = $_POST['OfficeName'];

    $sql = "INSERT INTO track_officer (pOfficer, pOfficerPass, pOfficerAdd, pOfficerEmail, pOfficerPhone, pOffice, regDate)
            VALUES (?, ?, ?, ?, ?, ?, NOW())";
    dbQuery($sql, array($ManagerName, $Password, $Address, $Email, $PhoneNo, $OfficeName));
    header('Location: managerParcelAddSuccess.php');
}//addManager

function updateStatus()
{
    $OfficeName = $_POST['OfficeName'];
    $pStatus = $_POST['status'];
    $pComment = $_POST['comments'];
    $cid = (int)$_POST['cid'];
    $trackID = $_POST['cons_no'];

    $sql = "INSERT INTO track_shipment (cid, trackID, pLocation, pStatus, pShipComments, pShipTime)
            VALUES (?, ?, ?, ?, ?, NOW())";
    dbQuery($sql, array($cid, $trackID, $OfficeName, $pStatus, $pComment));

    $sql_1 = "UPDATE track_courier SET pStatus = ? WHERE cid = ? AND trackID = ?";
    dbQuery($sql_1, array($pStatus, $cid, $trackID));

    $query = "SELECT * FROM track_courier WHERE cid = ? AND trackID = ?";
    $result = dbQuery($query, array($cid, $trackID));
    $row = dbFetchAssoc($result);
    if ($row) {
        sendMail($row['pReceive'], $row['receiveEmail'], $pStatus, $row['pShip'], $OfficeName, date('d/m/y h:i:s A'));
    }

    header('Location: updateParcelSuccess.php');
}//updateStatus

function addDispatch()
{
    $pDispatch = $_POST['DispatchName'];
    $pDispatchPass = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $pDispatchEmail = $_POST['Email'];
    $pDispatchPhone = $_POST['PhoneNo'];
    $pDispatchOffice = $_POST['OfficeName'];
    $pDispatchTransport = $_POST['Transport'];

    $sql = "INSERT INTO track_dispatch (pDispatch, pDispatchPass, pDispatchEmail, pDispatchPhone, pDispatchOffice, pDispatchTransport)
            VALUES (?, ?, ?, ?, ?, ?)";
    dbQuery($sql, array($pDispatch, $pDispatchPass, $pDispatchEmail, $pDispatchPhone, $pDispatchOffice, $pDispatchTransport));
    header('Location: dispatchAddSuccess.php');
} //addDispatch

function addUser()
{
    $userName = $_POST['UserName'];
    $userPass = password_hash($_POST['UserPass'], PASSWORD_DEFAULT);
    $userAdd = $_POST['UserAdd'];
    $userEmail = $_POST['UserEmail'];
    $userPhone = $_POST['UserPhone'];

    $sql = "INSERT INTO track_user (userName, userPass, userAdd, userEmail, userPhone)
            VALUES (?, ?, ?, ?, ?)";
    dbQuery($sql, array($userName, $userPass, $userAdd, $userEmail, $userPhone));
    header('Location: userAddSuccess.php');
} //addUser

function changePass()
{
    if (empty($_SESSION['user_name'])) {
        header('Location: loginParcel.php');
        exit;
    }
    $current = isset($_POST['txtcur']) ? $_POST['txtcur'] : '';
    $newPass = isset($_POST['txtp']) ? $_POST['txtp'] : '';
    $confirm = isset($_POST['txtcp']) ? $_POST['txtcp'] : '';
    $row = dbFetchAssoc(dbQuery("SELECT pOfficerPass FROM track_officer WHERE pOfficer = ?", array($_SESSION['user_name'])));
    if (!$row || !password_verify($current, $row['pOfficerPass'])) {
        die('Current password is wrong. Go back and try again.');
    }
    if ($newPass === '' || $newPass !== $confirm) {
        die('Passwords are empty or do not match. Go back and try again.');
    }
    $hash = password_hash($newPass, PASSWORD_DEFAULT);
    $sql = "UPDATE track_officer SET pOfficerPass = ? WHERE pOfficer = ?";
    dbQuery($sql, array($hash, $_SESSION['user_name']));
    header('Location: admins.php');
}//changePass

function logOut()
{
    $_SESSION = array();
    // Expire the cookie too, so the browser does not keep sending a dead session ID.
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        $p = session_get_cookie_params();
        setcookie(session_name(), '', array(
            'expires' => time() - 42000,
            'path' => $p['path'],
            'domain' => $p['domain'],
            'secure' => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => isset($p['samesite']) ? $p['samesite'] : 'Lax',
        ));
    }
    session_destroy();
    header('Location: loginParcel.php');
}//logOut
