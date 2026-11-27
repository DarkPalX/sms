<?php

$serverNameh = "110.34.191.78"; //serverName\instanceName
$connectionInfoh = array( "Database"=>"sms_db", "UID"=>"smsdb", "PWD"=>"C-FY@a4h0tK");
$conn = sqlsrv_connect( $serverNameh, $connectionInfoh);

$data='';
$msg='';
$i='';
if(isset($_GET['act'])){

	if($_GET['act'] == 1){

		$q = sqlsrv_query($conn,"delete from approval_steps where approval_id not in (select id from approvals)");		
		$qq = sqlsrv_query($conn,"delete from approval_steps where approval_id in (select id from approvals where supplier_id not in (select id from users))");		
		$a = sqlsrv_query($conn,"insert into approval_steps (approval_id, approver_id, status, is_current, created_at, updated_at, overridable, sequence) values
(10201, 3, 'Approved', 0, getdate(), getdate(), '', 2)");		
		$msg='Completed!';

	}
	

	if($_GET['act'] == 2){
		$q = sqlsrv_query($conn,"select * from approvals where status='Active'");
		$x='';
		while($r = sqlsrv_fetch_array($q)){
		     $e = sqlsrv_fetch_array(sqlsrv_query($conn,"select * from approval_steps where approval_id='".$r['id']."' and sequence=6"));
		     $count=sqlsrv_fetch_array(sqlsrv_query($conn,"select count(*) as t  from approval_steps where approval_id='".$r['id']."'"));
		     if(isset($e)){
		     }
		     else{
		     	if($count['t']>2){
			     	$x.="'".$r["id"]."',";
			     	$ins = sqlsrv_query($conn,"insert into approval_steps (approval_id, approver_id, status, is_current, created_at, updated_at, overridable, sequence) values (".$r['id'].", 6, 'Pending', 0, getdate(), getdate(), '4,5', 6)");
		     	}
		     }
		    
		}
		$data.='<tr>
		     		<td>'.rtrim($x,",").'</td>
		     	</tr>';
		$msg='Completed!';
	}

	if($_GET['act'] == 3){
		$q = sqlsrv_query($conn,"select distinct approval_id as id
			from approval_steps s left join approvals a on a.id=s.approval_id
			where a.status='Active' 
			");

		$x='';
		$i = 0;
		while($r = sqlsrv_fetch_array($q)){
		     $e = sqlsrv_fetch_array(sqlsrv_query($conn,"select * from approval_steps where approval_id='".$r['id']."' and status='Reject'"));
		     
		     $count=sqlsrv_fetch_array(sqlsrv_query($conn,"select count(*) as t  from approval_steps where approval_id='".$r['id']."'"));
		     if(isset($e)){
		     }
		     else{
		     	if($count['t']>2){		     		
		     		
			     	
			     	$pass = 1;
					$as=sqlsrv_query($conn,"select * from approval_steps where approval_id='".$r['id']."'");
					while($a = sqlsrv_fetch_array($as)){
						if($a['sequence']<=3){
							if($a['status'] == 'Hold')	{
								$pass = 0;
							}
						}
						if($a['sequence']==6){
							
							if($a['status'] == 'Approved')	{
								$pass = 0;
							}
						}
						if($a['sequence']>=7){
							if($a['status'] == 'Hold')	{
								$pass = 0;
							}
							if($a['status'] == 'Reject')	{
								$pass = 0;
							}
							if($a['status'] == 'Approved')	{
								$pass = 0;
							}
						}
					}
					if($pass == 1){
						$i++;
						$x.="'".$r["id"]."',";
						$update4=sqlsrv_query($conn,"update approval_steps set approver_id=10712,overridable='' where approval_id='".$r['id']."' and sequence=4");
						$update5=sqlsrv_query($conn,"update approval_steps set approver_id=5,overridable='' where approval_id='".$r['id']."' and sequence=5");
						$update5=sqlsrv_query($conn,"update approval_steps set approver_id=6,overridable='4,5' where approval_id='".$r['id']."' and sequence=6");
					}
		     	}
		     }
		    
		}

		// $nx = '';
		// $sql = sqlsrv_query($conn,"select * from approval_steps 
		// 	where approval_id in (".$x.") 
		// 	order by approval_id, sequence");
		// while($rs = sqlsrv_fetch_array($sql)){

		// }

		$data.='<tr>
		     		<td>'.rtrim($x,",").'</td>
		     	</tr>';
	}

	if($_GET['act'] == 4){
		$q = sqlsrv_query($conn,"update approval_steps set is_current=0 where id=2515");		
		$qq = sqlsrv_query($conn,"update approval_steps set is_current=1 where id=2516");	
		$a = sqlsrv_query($conn,"insert into approval_steps (approval_id, approver_id, status, is_current, created_at, updated_at, overridable, sequence) values
(10202, 3, 'Pending', 0, getdate(), getdate(), '', 2)");	
	}
	
}

echo '<table>'.$data.'</table>';
echo $msg;
echo "<br>".$i;
?>

<ol style="font-size:15px;">
	<li style="padding-top: 20px;"><a href="fixer.php?act=1">Fixed Upcoming Approval Page 404 Error</a></li>
	<li style="padding-top: 20px;"><a href="fixer.php?act=2">Fixed Approval Templates that dont have ivan's account</a></li>
	<li style="padding-top: 20px;"><a href="fixer.php?act=3">Fixed all the approval templates</a></li>
	<li style="padding-top: 20px;"><a href="fixer.php?act=4">Fixed the current approver tag</a></li>
</ol>
