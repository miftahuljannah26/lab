<!DOCTYPE html>
<html>
<head>
    <title>Inventaris Laboratorium</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

.sidebar{
    background: linear-gradient(
        180deg,
        #800000,
        #5c0000
    );
    min-height:100vh;
    position:relative;
}

.sidebar::after{
    content:'';
    position:absolute;
    top:0;
    right:0;
    width:4px;
    height:100%;
    background:linear-gradient(
        to bottom,
        #ffcccc,
        #ffffff,
        #ffcccc
    );
}

.sidebar .nav-link{
    color:white;
    padding:12px;
    margin-bottom:6px;
    border-radius:10px;
    transition:.3s;
}

.sidebar .nav-link:hover{
    background:rgba(255,255,255,.2);
    color:white;
    padding-left:18px;
}

.sidebar img{
    background:white;
    padding:8px;
    border-radius:50%;
    box-shadow:0 4px 10px rgba(0,0,0,.3);
}

</style>
</head>
<body>