<?php
session_start();  // MUST be before any output

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login_btn'])) {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
       
        if ($email === 'student@philtech.edu' && $password === 'demo123') {
            $_SESSION['logged_in'] = true;
            $_SESSION['name'] = 'Alex Johnson';
            $_SESSION['email'] = $email;
            $success_msg = 'Welcome back! You are now logged in.';
        } else {
            $error_msg = 'Invalid email or password. Try student@philtech.edu / demo123';
        }
    } elseif (isset($_POST['register_btn'])) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($name && $email && $password) {
            $_SESSION['logged_in'] = true;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $success_msg = 'Registration successful! Welcome to Philtech.';
        } else {
            $error_msg = 'Please fill all fields.';
        }
    }
    
    if ($success_msg) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => $success_msg];
    } elseif ($error_msg) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => $error_msg];
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$user_name = $logged_in ? ($_SESSION['name'] ?? 'User') : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Philtech | Professional Programs – SHS & College</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ========== ALL YOUR CSS (SAME AS BEFORE) ========== */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f9fafb;
        }
        .alert-box.show {
            transform: translateY(0);
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 100px;
            backdrop-filter: blur(20px);
            display: flex;
            align-items: center;
            z-index: 99;
            background: rgba(0, 0, 0, 0.3);
        }

        .logo {
            color: #fff;
            font-size: 30px;
            font-weight: 700;
            text-decoration: none;
            margin-right: auto;
            letter-spacing: 1px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            margin-left: 40px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #ffb347;
        }

        .user-auth {
            margin-left: 40px;
        }

        .user-auth .login-btn-modal {
            height: 40px;
            padding: 0 35px;
            background-color: transparent;
            border: 2px solid #fff;
            border-radius: 40px;
            font-size: 16px;
            color: #fff;
            font-weight: 500;
            cursor: pointer;
            transition: .5s;
        }

        .user-auth .login-btn-modal:hover {
            background-color: #fff;
            color: #1a2c3e;
            border-color: #fff;
        }

        /* Hero Section with two columns */
        .hero-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.45)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') no-repeat;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 0 100px;
            position: relative;
        }

        .hero-container {
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
            flex-wrap: wrap;
        }

        .hero-content {
            flex: 1;
            min-width: 300px;
            color: #fff;
        }

        .hero-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            display: inline-block;
            padding: 8px 20px;
            border-radius: 40px;
            font-size: 14px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .hero-content h1 {
            font-size: 52px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.95;
            line-height: 1.6;
        }

        .btn-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: #ffb347;
            color: #1a2c3e;
            padding: 12px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary:hover {
            background: #ffa01e;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
            padding: 12px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-outline:hover {
            background: #fff;
            color: #1a2c3e;
            transform: translateY(-2px);
        }

        .collab-row {
            margin-top: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(4px);
            display: inline-flex;
            padding: 8px 18px;
            border-radius: 60px;
        }

        .collab-row i {
            font-size: 24px;
        }

        /* Hero image card - placing the enrollment photo on the right */
        .hero-image-card {
            flex: 1;
            min-width: 320px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .enrollment-img {
            width: 100%;
            max-width: 520px;
            border-radius: 28px;
            box-shadow: 0 30px 40px -20px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.2);
            transition: transform 0.4s ease;
            backdrop-filter: blur(0px);
            background: rgba(255, 255, 255, 0.08);
            padding: 8px;
        }

        .enrollment-img:hover {
            transform: scale(1.02);
        }

        /* Stats Section */
        .stats-section {
            background: #f8f9fa;
            padding: 60px 100px;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-item {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 42px;
            font-weight: 800;
            color: #ffb347;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 16px;
            color: #666;
            font-weight: 500;
        }

        /* Features Section */
        .features-section {
            padding: 80px 100px;
            background: #fff;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            margin-bottom: 15px;
            color: #1a2c3e;
        }

        .section-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 50px;
            font-size: 18px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #1a2c3e;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #1a2c3e, #2c4b66);
            padding: 80px 100px;
            text-align: center;
            color: white;
        }

        .cta-section h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        /* Footer */
        footer {
            background: #0b1f2c;
            color: #cbdbe2;
            padding: 60px 100px 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-col h4 {
            color: white;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .footer-col p,
        .footer-col a {
            color: #b0c4de;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .footer-col a:hover {
            color: #ffb347;
            transform: translateX(5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            margin-top: 40px;
            border-top: 1px solid #1f4055;
        }

        /* Auth Modal Styles */
        .auth-modal {
            position: fixed;
            width: 420px;
            height: 440px;
            background: rgba(0, 0, 0, .3);
            border: 2px solid rgba(255, 255, 255, .3);
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0, 0, 0, .3);
            backdrop-filter: blur(20px);
            color: #fff;
            inset: 0;
            margin: auto;
            display: flex;
            align-items: center;
            overflow: hidden;
            transform: scale(0);
            transition: height .2s ease, transform .5s ease;
            z-index: 1000;
        }

        .auth-modal.show {
            transform: scale(1);
        }

        .auth-modal.slide {
            height: 520px;
        }

        .auth-modal .form-box {
            width: 100%;
            padding: 40px;
        }

        .auth-modal.slide .form-box.login,
        .auth-modal.slide .form-box.register {
            transform: translateX(0);
            transition: transform .18s ease;
        }

        .auth-modal.slide .form-box.login {
            transform: translateX(-400px);
            transition: none;
        }

        .auth-modal .form-box.register {
            position: absolute;
            transform: translateX(400px);
        }

        .form-box h2 {
            font-size: 35px;
            text-align: center;
        }

        .input-box {
            position: relative;
            width: 100%;
            height: 50px;
            margin: 30px 0;
        }

        .input-box input {
            width: 100%;
            height: 100%;
            background-color: transparent;
            border: 2px solid rgba(255, 255, 255, .3);
            outline: none;
            border-radius: 40px;
            padding: 20px 45px 20px 20px;
            font-size: 16px;
            color: #fff;
        }

        .input-box input::placeholder {
            color: #fff;
        }

        .input-box i {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
        }

        .btn {
            width: 100%;
            height: 45px;
            background: #fff;
            border: none;
            border-radius: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
            font-size: 16px;
            cursor: pointer;
            color: #222;
            font-weight: 500;
        }

        .form-box p {
            text-align: center;
            margin: 25px 0 10px;
            font-size: 14.5px;
        }

        .form-box p a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }

        .form-box p a:hover {
            text-decoration: underline;
        }

        .auth-modal .close-btn-modal {
            position: absolute;
            top: 0px;
            right: 0px;
            width: 45px;
            background: #fff;
            border: none;
            border-bottom-left-radius: 20px;
            font-size: 34px;
            color: #222;
            cursor: pointer;
            z-index: 1;
        }

        .profile-box {
            position: relative;
        }

        .profile-box .avatar-circle {
            width: 40px;
            height: 40px;
            background-color: #fff;
            border-radius: 50%;
            line-height: 40px;
            text-align: center;
            font-size: 25px;
            color: #222;
            font-weight: 600;
            cursor: pointer;
        }

        .profile-box .dropdown {
            position: absolute;
            top: 50px;
            right: 0;
            padding: 10px;
            background: #fff;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            transform: translateY(20px);
            opacity: 0;
            pointer-events: none;
            transition: .5s;
            min-width: 150px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .profile-box.show .dropdown {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .profile-box .dropdown a {
            padding: 8px 16px;
            border-radius: 6px;
            color: #222;
            text-decoration: none;
            font-weight: 500;
            margin: 2px 0;
            transition: .2s;
        }

        .profile-box .dropdown a:hover {
            background-color: #f0f0f0;
        }

        .alert-box {
            position: fixed;
            inset: 0;
            top: 35px;
            margin: 0 auto;
            width: 350px;
            height: 70px;
            background: #fff;
            border-radius: 12px;
            padding: 0 15px;
            z-index: 100;
            overflow: hidden;
            transform: translateY(calc(-100% - 35px));
            transition: .5s ease;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .alert-box.show {
            transform: translateY(0);
        }

        .alert {
            display: flex;
            align-items: center;
            height: 100%;
            color: #222;
            font-weight: 500;
        }

        .alert::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: #0abf30;
            animation: progress 6s linear forwards;
        }

        .alert.error::after {
            background: #f00;
        }

        @keyframes progress {
            100% {
                width: 0;
            }
        }

        .alert i {
            font-size: 35px;
            color: #0abf30;
            margin-right: 8px;
        }

        .alert.error i {
            color: #f00;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .hero-wrapper {
                padding: 0 40px;
            }

            .hero-container {
                flex-direction: column;
                text-align: center;
                padding: 100px 0 60px;
            }

            .hero-content {
                text-align: center;
            }

            .btn-group {
                justify-content: center;
            }

            .collab-row {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-image-card {
                margin-top: 20px;
            }

            .enrollment-img {
                max-width: 90%;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
            }

            nav a {
                margin-left: 20px;
                font-size: 14px;
            }

            .user-auth {
                margin-left: 20px;
            }

            .hero-wrapper {
                padding: 0 20px;
            }

            .hero-content h1 {
                font-size: 32px;
            }

            .stats-section,
            .features-section,
            .cta-section {
                padding: 50px 20px;
            }

            footer {
                padding: 40px 20px 20px;
            }

            .auth-modal {
                width: 90%;
                margin: 0 auto;
            }
        }

        /* Additional existing styles for program cards */
        .programs-showcase {
            padding: 90px 100px;
            background: linear-gradient(145deg, #f5f7fc 0%, #ffffff 100%);
            position: relative;
        }

        .programs-showcase::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #ffb347, transparent);
        }

        .programs-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 80px;
        }

        .program-category {
            background: #ffffff;
            border-radius: 48px;
            padding: 56px 48px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .program-category:hover {
            box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.12);
            border-color: rgba(255, 179, 71, 0.3);
        }

        .program-category::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 10%;
            width: 80%;
            height: 4px;
            background: linear-gradient(90deg, transparent, #ffb347, #ff8c2e, #ffb347, transparent);
            border-radius: 4px 4px 0 0;
            opacity: 0.7;
        }

        .category-title {
            font-size: 40px;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(125deg, #1a2c3e 0%, #2c4b66 100%);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            text-align: center;
            position: relative;
        }

        .category-title i {
            font-size: 48px;
            background: linear-gradient(135deg, #ffb347, #ff8c2e);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .category-title::after {
            content: '';
            position: absolute;
            bottom: -16px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #ffb347, #ff8c2e);
            border-radius: 3px;
        }

        .program-list {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            justify-content: center;
            align-items: stretch;
        }

        .program-card {
            flex: 1;
            min-width: 320px;
            max-width: 380px;
            background: #ffffff;
            border-radius: 28px;
            padding: 32px 28px;
            transition: all 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid #e8edf2;
            position: relative;
            backdrop-filter: blur(0px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.02);
        }

        .program-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 28px;
            padding: 2px;
            background: linear-gradient(135deg, #ffb347, #ff8c2e, #ffb347);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }

        .program-card:hover::before {
            opacity: 1;
        }

        .program-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.18);
            border-color: rgba(255, 179, 71, 0.5);
        }

        .program-name {
            font-size: 24px;
            font-weight: 700;
            color: #1a2c3e;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f0f3f8;
            letter-spacing: -0.2px;
        }

        .program-name i {
            font-size: 36px;
            background: linear-gradient(135deg, #ffb347, #ff8c2e);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .subjects-list {
            list-style: none;
            margin: 20px 0 0;
        }

        .subjects-list li {
            padding: 10px 0;
            font-weight: 500;
            color: #3a5468;
            border-bottom: 1px solid #f0f4f9;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            transition: 0.2s;
        }

        .subjects-list li i {
            font-size: 18px;
            color: #ffb347;
        }

        .subjects-list li:hover {
            padding-left: 8px;
            color: #ffb347;
        }

        .big-apply {
            text-align: center;
            margin-top: 56px;
            position: relative;
        }

        .btn-apply-big {
            background: linear-gradient(105deg, #ffb347, #ff9f2e, #ffb347);
            background-size: 200% auto;
            color: #1a2c3e;
            padding: 18px 56px;
            border-radius: 60px;
            font-weight: 800;
            font-size: 20px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            transition: all 0.4s ease;
            box-shadow: 0 15px 30px -8px rgba(255, 179, 71, 0.5);
            border: none;
            cursor: pointer;
            letter-spacing: 0.8px;
            position: relative;
            overflow: hidden;
        }

        .btn-apply-big::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.6s ease;
        }

        .btn-apply-big:hover::before {
            left: 100%;
        }

        .btn-apply-big:hover {
            background-position: right center;
            transform: scale(1.03) translateY(-3px);
            box-shadow: 0 22px 40px -12px rgba(255, 179, 71, 0.7);
            color: #0f1f2c;
        }

        .btn-apply-big i {
            font-size: 26px;
            transition: transform 0.2s;
        }

        .btn-apply-big:hover i {
            transform: translateX(6px);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }

        .program-card {
            animation: fadeInUp 0.5s ease backwards;
        }
        .program-card:nth-child(1) { animation-delay: 0.05s; }
        .program-card:nth-child(2) { animation-delay: 0.1s; }
        .program-card:nth-child(3) { animation-delay: 0.15s; }
    </style>
</head>
<body>

<header>
    <a href="sample.php" class="logo">PHILTECH</a>
    <nav>
        <a href="sample.php">Home</a>
        <a href="about_sample.php">About</a>
        <a href="service_sample.php">Services</a>
        <a href="contact_sample.php">Contact</a>
    </nav>
    <div class="user-auth">
        <?php if ($logged_in): ?>
        <div class="profile-box">
            <div class="avatar-circle"><?= strtoupper(substr($user_name, 0, 1)) ?></div>
            <div class="dropdown">
                <a href="profile_card.php">My Account</a>
                <a href="?logout=1">Sign Out</a>
            </div>
        </div>
        <?php else: ?>
        <button type="button" class="login-btn-modal">Login</button>
        <?php endif; ?>
    </div>
</header>

<div class="hero-wrapper">
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge">✨ Since 2012 — Excellence in education</div>
            <h1>Welcome to Philtech<br>Empowering students with world-class education</h1>
            <p>Innovative learning experiences. Join us in shaping tomorrow's leaders through excellence in education and commitment to student success.</p>
            <div class="btn-group">
                <a href="#programsSection" class="btn-primary">Explore Programs <i class='bx bx-right-arrow-alt'></i></a>
                <a href="about_sample.php" class="btn-outline">Learn More</a>
            </div>
            <div class="collab-row">
                <i class='bx bxs-group'></i>
                <span>👩‍🎓👨‍🎓📚 SHS · College · Future leaders</span>
            </div>
        </div>
        <div class="hero-image-card">
            <img class="enrollment-img" src="PHOTO ENROLL.jpg" alt="Enrollment">
        </div>
    </div>
</div>

<div class="stats-section">
    <div class="stats-container">
        <div class="stat-item"><div class="stat-number">10,000+</div><div class="stat-label">Students Enrolled</div></div>
        <div class="stat-item"><div class="stat-number">50+</div><div class="stat-label">Expert Faculty</div></div>
        <div class="stat-item"><div class="stat-number">10+</div><div class="stat-label">Programs Offered</div></div>
        <div class="stat-item"><div class="stat-number">95%</div><div class="stat-label">Placement Rate</div></div>
    </div>
</div>

<div class="programs-showcase" id="programsSection">
    <div class="programs-grid">
        <div class="program-category">
            <h2 class="category-title"><i class='bx bxs-graduation'></i> Senior High School Program</h2>
            <div class="program-list">
                <div class="program-card">
                    <div class="program-name"><i class='bx bxs-briefcase'></i> ABM</div>
                    <ul class="subjects-list">
                        <li><i class='bx bxs-book'></i> Fundamentals of Accountancy</li>
                        <li><i class='bx bxs-chart'></i> Business Math & Management</li>
                        <li><i class='bx bxs-bank'></i> Organization & Management</li>
                        <li><i class='bx bx-calculator'></i> Business Finance</li>
                    </ul>
                </div>
                <div class="program-card">
                    <div class="program-name"><i class='bx bxs-laptop'></i> ICT</div>
                    <ul class="subjects-list">
                        <li><i class='bx bx-code-alt'></i> Programming (Java/C++)</li>
                        <li><i class='bx bx-network-chart'></i> Computer Networking</li>
                        <li><i class='bx bx-data'></i> Database Management</li>
                        <li><i class='bx bx-shield'></i> Web Development & UI/UX</li>
                    </ul>
                </div>
                <div class="program-card">
                    <div class="program-name"><i class='bx bxs-brain'></i> HUMSS</div>
                    <ul class="subjects-list">
                        <li><i class='bx bx-pen'></i> Creative Writing</li>
                        <li><i class='bx bx-globe'></i> World Religions & Beliefs</li>
                        <li><i class='bx bx-landscape'></i> Philippine Politics & Governance</li>
                        <li><i class='bx bx-heart'></i> Community Engagement</li>
                    </ul>
                </div>
            </div>
            <div class="big-apply">
                <button id="shsEnrollBtn" class="btn-apply-big" data-url="shs_apply.php">🎓 ENROLL IN SHS PROGRAM <i class='bx bxs-right-arrow'></i></button>
            </div>
        </div>

        <div class="program-category">
            <h2 class="category-title"><i class='bx bxs-building'></i> College Program</h2>
            <div class="program-list">
                <div class="program-card">
                    <div class="program-name"><i class='bx bx-code-curly'></i> BSCS</div>
                    <ul class="subjects-list">
                        <li><i class='bx bx-cog'></i> Data Structures & Algorithms</li>
                        <li><i class='bx bx-cloud'></i> C++ learning</li>
                        <li><i class='bx bx-mobile-alt'></i> web development</li>
                        <li><i class='bx bx-lock-open'></i> game development</li>
                    </ul>
                </div>
                <div class="program-card">
                    <div class="program-name"><i class='bx bxs-chalkboard'></i> BTVTED</div>
                    <ul class="subjects-list">
                        <li><i class='bx bx-book-open'></i> Tech-Voc Pedagogy</li>
                        <li><i class='bx bx-wrench'></i> Industrial Arts & Design</li>
                        <li><i class='bx bx-hdd'></i> ICT Integration in Teaching</li>
                        <li><i class='bx bxs-school'></i> Assessment & Curriculum Dev</li>
                    </ul>
                </div>
                <div class="program-card">
                    <div class="program-name"><i class='bx bxs-folder-open'></i> BSOA</div>
                    <ul class="subjects-list">
                        <li><i class='bx bx-file'></i> Office Management & Procedures</li>
                        <li><i class='bx bx-stats'></i> Administrative Communications</li>
                        <li><i class='bx bx-time'></i> Records & HR Management</li>
                        <li><i class='bx bx-calendar'></i> Event Coordination</li>
                    </ul>
                </div>
            </div>
            <div class="big-apply">
                <button id="collegeApplyBtn" class="btn-apply-big" data-url="college_apply.php">📚 APPLY FOR COLLEGE PROGRAM <i class='bx bxs-pencil'></i></button>
            </div>
        </div>
    </div>
</div>

<div class="features-section">
    <h2 class="section-title">Excellence in Education</h2>
    <p class="section-subtitle">At Philtech, we're committed to providing exceptional educational experiences that prepare students for success.</p>
    <div class="features-grid">
        <div class="feature-card"><div class="feature-icon">📊</div><h3>ABM</h3><p>Accountancy, Business & Management with real-world simulations.</p></div>
        <div class="feature-card"><div class="feature-icon">💻</div><h3>ICT</h3><p>Information Computer Technology · Programming & networking.</p></div>
        <div class="feature-card"><div class="feature-icon">🧠</div><h3>HUMSS</h3><p>Humanities & Social Sciences · critical thinking for leaders.</p></div>
        <div class="feature-card"><div class="feature-icon">📁</div><h3>BSOA</h3><p>Office Administration - professional skills.</p></div>
        <div class="feature-card"><div class="feature-icon">🎓</div><h3>BTVTED</h3><p>Technical Teacher Education.</p></div>
        <div class="feature-card"><div class="feature-icon">🎓</div><h3>BSCS</h3><p>Computer Science </p></div>
    </div>
</div>

<div class="cta-section">
    <h2>Ready to Start Your Journey?</h2>
    <p>Join thousands of students who have transformed their lives through education at Philtech.</p>
</div>

<footer>
    <div class="footer-content">
        <div class="footer-col">
            <h4>Philtech</h4>
            <p>Empowering students with quality education and innovative learning experiences. Building tomorrow's leaders through excellence in education.</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="sample.php">Home</a>
            <a href="about_sample.php">About Us</a>
            <a href="#">Enrollment</a>
            <a href="contact.php">Contact</a>
        </div>
        <div class="footer-col">
            <h4>Contact Info</h4>
            <p><i class='bx bx-map'></i> 📍 CRDM Building, Congressional Rd, Maderan, General Mariano Alvarez, 4117 Cavite</p>
            <p><i class='bx bx-phone'></i> 📞 09972240222</p>
            <p ><i class='bx bx-envelope'></i><a href="//www.facebook.com/philtechgma2013"> ✉️ philtechgma2013 </a></p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2026 Philtech Technological Institution. All rights reserved.</p>
    </div>
</footer>

<div class="auth-modal">
    <button type="button" class="close-btn-modal"><i class='bx bx-x'></i></button>
    <div class="form-box login">
        <h2>Login</h2>
        <form action="" method="POST">
            <div class="input-box">
                <input type="email" name="email" placeholder="Email" required>
                <i class='bx bx-envelope'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
                <i class='bx bx-lock'></i>
            </div>
            <button type="submit" name="login_btn" class="btn">Login</button>
            <p>Don't have an account? <a href="#" class="register-link">Register</a></p>
        </form>
    </div>
    <div class="form-box register">
        <h2>Register</h2>
        <form action="" method="POST">
            <div class="input-box">
                <input type="text" name="name" placeholder="Name" required>
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input type="email" name="email" placeholder="Email" required>
                <i class='bx bxs-envelope'></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
                <i class='bx bxs-lock'></i>
            </div>
            <button type="submit" name="register_btn" class="btn">Register</button>
            <p>Already have an account? <a href="#" class="login-link">Login</a></p>
        </form>
    </div>
</div>

<?php if ($flash): ?>
<div class="alert-box show">
    <div class="alert <?= $flash['type'] ?>">
        <i class='bx <?= $flash['type'] === 'success' ? 'bxs-check-circle' : 'bxs-x-circle' ?>'></i>
        <span><?= htmlspecialchars($flash['msg']) ?></span>
    </div>
</div>
<?php endif; ?>

<script>
    // Pass login state from PHP
    const userLoggedIn = <?php echo json_encode($logged_in); ?>;
    const authModal = document.querySelector('.auth-modal');
    const closeModalBtn = document.querySelector('.close-btn-modal');
    const loginModalBtn = document.querySelector('.login-btn-modal');
    const registerLink = document.querySelector('.register-link');
    const loginLink = document.querySelector('.login-link');

    function openModal() {
        if (authModal) authModal.classList.add('show');
    }
    function closeModal() {
        if (authModal) authModal.classList.remove('show');
        if (authModal && authModal.classList.contains('slide')) authModal.classList.remove('slide');
    }
    function switchToRegister() {
        if (authModal) authModal.classList.add('slide');
    }
    function switchToLogin() {
        if (authModal) authModal.classList.remove('slide');
    }

    if (loginModalBtn) loginModalBtn.addEventListener('click', openModal);
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (registerLink) registerLink.addEventListener('click', (e) => { e.preventDefault(); switchToRegister(); });
    if (loginLink) loginLink.addEventListener('click', (e) => { e.preventDefault(); switchToLogin(); });

    const profileBox = document.querySelector('.profile-box');
    if (profileBox) {
        const avatar = profileBox.querySelector('.avatar-circle');
        if (avatar) avatar.addEventListener('click', () => profileBox.classList.toggle('show'));
        document.addEventListener('click', (e) => { if (!profileBox.contains(e.target)) profileBox.classList.remove('show'); });
    }

    const shsBtn = document.getElementById('shsEnrollBtn');
    const collegeBtn = document.getElementById('collegeApplyBtn');

    function handleProtectedAction(event, targetUrl) {
        event.preventDefault();
        if (userLoggedIn === true) {
            window.location.href = targetUrl;
        } else {
            openModal();
            setTimeout(() => {
                const emailInput = authModal?.querySelector('.form-box.login input[type="email"]');
                if (emailInput) emailInput.focus();
            }, 200);
        }
    }

    if (shsBtn) {
        shsBtn.addEventListener('click', (e) => {
            const url = shsBtn.getAttribute('data-url');
            if (url) handleProtectedAction(e, url);
        });
    }
    if (collegeBtn) {
        collegeBtn.addEventListener('click', (e) => {
            const url = collegeBtn.getAttribute('data-url');
            if (url) handleProtectedAction(e, url);
        });
    }

    const alertBox = document.querySelector('.alert-box');
    if (alertBox && alertBox.classList.contains('show')) {
        setTimeout(() => alertBox.classList.remove('show'), 4000);
    }
</script>
</body>
</html>