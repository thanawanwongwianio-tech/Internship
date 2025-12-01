<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนเข้าร่วมฝึกอบรม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; }
    </style>
</head>

<body class="bg-gray-100 flex flex-col h-screen overflow-hidden">
    <header class="bg-yellow-400 px-6 h-16 flex justify-between items-center shadow-md z-50 flex-shrink-0">
        <div class="flex items-center gap-4">
            <img src="{{ asset('asset/images/logo.png') }}" 
                alt="Logo" 
                class="h-12 w-auto object-contain drop-shadow-lg">            
            <div class="h-8 w-px bg-gray-800/20 mx-2 hidden md:block"></div>
            <h2 class="text-gray-800 text-lg font-bold hidden md:block">ระบบลงทะเบียนเข้าร่วมฝึกอบรม</h2>
        </div>
        <button class="bg-white border border-gray-300 text-gray-800 px-5 py-1.5 rounded hover:bg-gray-50 transition text-sm font-medium shadow-sm">
            เข้าสู่ระบบ
        </button>
    </header>

</body>
</html>