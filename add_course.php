<?php
include_once("permission.php");
if(!is_teacher()){
     echo "璇蜂互鏁欏笀韬唤鐧诲綍锛?;
     return;
}
$account_no = <?php
include_once("permission.php");
if(!is_teacher()){
     echo "璇蜂互鏁欏笀韬唤鐧诲綍锛?;
     return;
}
$account_no = $_SESSION["account_no"];
?>
<form action="process_add_course.php" method="post">
璇剧▼鍚嶏細<input type="text" name="course_name"/><br/>
涓婇檺锛?select name="up_limit">
<option value="60">60浜轰笂闄?/option>
<option value="150">150浜轰笂闄?/option>
<option value="230">230浜轰笂闄?/option>
</select>
<br/>
鎻忚堪锛?textarea name="description"/></textarea><br/>
宸ュ彿锛?input type="text" name="teacher_no" value="<?php echo $account_no;?>" readonly>
<br/>
<input type="submit" value="娣诲姞璇剧▼"/>
<input type="reset" value="閲嶅～"/>
</form>SESSION["id"];
?>
<form action="process_add_course.php" method="post">
璇剧▼鍚嶏細<input type="text" name="course_name"/><br/>
涓婇檺锛?select name="up_limit">
<option value="60">60浜轰笂闄?/option>
<option value="150">150浜轰笂闄?/option>
<option value="230">230浜轰笂闄?/option>
</select>
<br/>
鎻忚堪锛?textarea name="description"/></textarea><br/>
宸ュ彿锛?input type="text" name="teacher_no" value="<?php echo $account_no;?>" readonly>
<br/>
<input type="submit" value="娣诲姞璇剧▼"/>
<input type="reset" value="閲嶅～"/>
</form>
