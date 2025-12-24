<?php
include_once("permission.php");
if(!is_admin()){
     echo "请以管理员身份登录！";
     return;
}
?>
<form action="process_reset_password.php" method="post">
账号：<input type="text" name="account_no"/><br/>
新密码：<input type="password" name="password"/><br/>
角色：<select name="role" size="2">
<option value="student" selected>学生</option>
<option value="teacher">教师</option>

</select>
<br/>
<input type="submit" value="密码重置"/>
<input type="reset" value="重填"/>
</form>