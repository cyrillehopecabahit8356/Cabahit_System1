<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System 1 - Product Inventory (Main CRUD)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; margin: 0; padding: 20px; }
        .container { max-width: 850px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; font-size: 22px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #34495e; color: #fff; }
        a.btn, button.btn { display: inline-block; padding: 6px 14px; background: #2980b9; color: #fff; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; font-size: 13px; }
        a.btn.delete { background: #c0392b; }
        a.btn.add { background: #27ae60; margin-bottom: 15px; }
        input[type=text], input[type=number], select { padding: 8px; width: 100%; box-sizing: border-box; margin: 8px 0 15px; border: 1px solid #ccc; border-radius: 4px; }
        .badge { background: #eee; padding: 2px 8px; border-radius: 10px; font-size: 12px; color: #555; }
    </style>
</head>
<body>
<div class="container">
    <span class="badge">SYSTEM 1 &middot; MAIN CRUD &middot; PORT 80</span>
