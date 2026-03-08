<!DOCTYPE html>
<html>
<head>
    <title>CloudRevol</title>

    <style>

        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
            background:#0f172a;
            color:#ffffff;
        }

        header{
            padding:20px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            background:#020617;
        }

        .logo{
            font-size:22px;
            font-weight:bold;
            color:#38bdf8;
        }

        .hero{
            text-align:center;
            padding:120px 20px;
        }

        .hero h1{
            font-size:48px;
            margin-bottom:20px;
        }

        .hero p{
            font-size:18px;
            color:#cbd5f5;
            max-width:700px;
            margin:auto;
        }

        .btn{
            display:inline-block;
            margin-top:30px;
            padding:14px 32px;
            background:#38bdf8;
            color:#000;
            text-decoration:none;
            border-radius:6px;
            font-weight:bold;
        }

        .features{
            display:flex;
            justify-content:center;
            gap:30px;
            padding:80px 40px;
        }

        .card{
            background:#020617;
            padding:30px;
            width:260px;
            border-radius:10px;
            text-align:center;
        }

        .card h3{
            margin-bottom:10px;
        }

        footer{
            text-align:center;
            padding:30px;
            color:#94a3b8;
        }

    </style>

</head>

<body>

<header>
    <div class="logo">CloudRevol</div>
</header>


<section class="hero">

    <h1>Cloud Hosting Made Simple</h1>

    <p>
        Deploy, manage and monitor your servers and websites from a single platform.
        CloudRevol automates cloud infrastructure so you can focus on your business.
    </p>

    <a href="#" class="btn">Get Started</a>

</section>


<section class="features">

    <div class="card">
        <h3>⚡ One Click Deploy</h3>
        <p>Launch servers and applications instantly.</p>
    </div>

    <div class="card">
        <h3>📊 Smart Monitoring</h3>
        <p>Automatic website and server monitoring with alerts.</p>
    </div>

    <div class="card">
        <h3>🔐 Secure Platform</h3>
        <p>Enterprise-grade security for all workloads.</p>
    </div>

</section>


<footer>

© {{ date('Y') }} CloudRevol — All rights reserved.

</footer>

</body>
</html>
