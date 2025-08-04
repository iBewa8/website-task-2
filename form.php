<form method="POST" action="insert.php">
    الاسم: <input type="text" name="name"><br>
    الإيميل: <input type="email" name="email"><br>
    الجوال: <input type="text" name="phone"><br>
    الجنس:
    <select name="gender">
        <option value="ذكر">ذكر</option>
        <option value="أنثى">أنثى</option>
    </select><br>
    تاريخ الميلاد: <input type="date" name="birthdate"><br>
    الحالة:
    <select name="status">
        <option value="نشط">نشط</option>
        <option value="غير نشط">غير نشط</option>
    </select><br>
    <input type="submit" value="إرسال">
</form>