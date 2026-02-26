<!DOCTYPE html>
<html>
<head>
    <title>แจ้งผลการฝึกอบรม</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    
    <h3>เรียน คุณ {{ $user->information->firstname ?? $user->information->firstname_en ?? $user->username }},</h3>

    <p>สำนักหอสมุด มหาวิทยาลัยบูรพา ขอแจ้งผลการเข้าร่วมฝึกอบรมในหลักสูตร: <strong>{{ $courseName }}</strong></p>

    <div style="padding: 15px; border-radius: 5px; margin: 20px 0; 
        {{ $statusType == 'passed' ? 'background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724;' : '' }}
        {{ $statusType == 'failed' ? 'background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24;' : '' }}
    ">
        <strong>ผลการฝึกอบรมของคุณ: </strong><br><br>
        @if($statusType == 'passed')
            <span style="font-size: 18px;">✅ <strong>ผ่านเกณฑ์การประเมิน</strong></span>
            <p style="margin-top: 10px; font-size: 14px;">คุณสามารถเข้าสู่ระบบเพื่อดาวน์โหลดวุฒิบัตร (หากมี) ได้ที่เมนู "ประวัติการลงทะเบียน"</p>
        @elseif($statusType == 'failed')
            <span style="font-size: 18px;">❌ <strong>ไม่ผ่านเกณฑ์การประเมิน</strong></span>
            <p style="margin-top: 10px; font-size: 14px;">อาจเกิดจากเวลาเข้าร่วมไม่ครบตามเกณฑ์ที่กำหนด หรือไม่ผ่านการทำแบบทดสอบ หากมีข้อสงสัยกรุณาติดต่อเจ้าหน้าที่</p>
        @endif
    </div>

    <p>ขอบคุณที่ให้ความสนใจและเข้าร่วมกิจกรรมกับเราครับ</p>
    <p><strong>BUU LIB Training System</strong></p>
</body>
</html>