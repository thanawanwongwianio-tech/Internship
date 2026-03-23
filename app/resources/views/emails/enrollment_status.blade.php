<!DOCTYPE html>
<html>
<head>
    <title>แจ้งเตือนสถานะการอบรม</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    
    <h3>เรียน คุณ {{ $user->information->firstname ?? $user->information->firstname_en }}</h3>

    <p>ระบบขอแจ้งให้ทราบเกี่ยวกับการลงทะเบียนหลักสูตร: <strong>{{ $courseName }}</strong></p>

    <div style="padding: 15px; border-radius: 5px; margin: 20px 0; 
        {{ $statusType == 'approved' ? 'background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724;' : '' }}
        {{ $statusType == 'rejected' ? 'background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24;' : '' }}
        {{ $statusType == 'registered' ? 'background-color: #cce5ff; border: 1px solid #b8daff; color: #004085;' : '' }}
        {{ $statusType == 'canceled' ? 'background-color: #fff3cd; border: 1px solid #ffeeba; color: #856404;' : '' }}
    ">
        <strong>สถานะปัจจุบัน: </strong>
        @if($statusType == 'approved')
            <span>✅ ได้รับการอนุมัติเรียบร้อยแล้ว</span>
        @elseif($statusType == 'rejected')
            <span>❌ เจ้าหน้าที่ยกเลิกการลงทะเบียน</span>
        @elseif($statusType == 'registered')
            <span>⏳ ลงทะเบียนสำเร็จ (อยู่ระหว่างรอการอนุมัติ)</span>
        @elseif($statusType == 'canceled')
            <span>⚠️ ยกเลิกการลงทะเบียน</span>
        @endif
    </div>

    @if( ($statusType == 'rejected' || $statusType == 'canceled') && $note)
        <p><strong>หมายเหตุ:</strong> {{ $note }}</p>
    @endif

    <p>ขอบคุณที่ใช้บริการระบบลงทะเบียนฝึกอบรม BUU LIB</p>
</body>
</html>