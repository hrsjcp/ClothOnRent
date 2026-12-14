<?php
require_once __DIR__.'/../../config/config.php';
require_once ROOT_PATH.'/includes/session.php';
require_once ROOT_PATH.'/config/database.php';
function ae($v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function aq($sql,$params=[]){ global $pdo; $s=$pdo->prepare($sql); $s->execute($params); return $s; }
function au($path=''){ return BASE_URL.'admin/'.$path; }
function ar($path){ header('Location: '.au($path)); exit; }
function csrf(){ return $_SESSION['admin_csrf'] ??= bin2hex(random_bytes(32)); }
function token(){ echo '<input type="hidden" name="csrf" value="'.ae(csrf()).'">'; }
function postOnly(){ if($_SERVER['REQUEST_METHOD']!=='POST'||!is_string($_POST['csrf']??null)||!hash_equals(csrf(),$_POST['csrf'])){http_response_code(403);exit('Invalid request');} }
function flash($s){ $_SESSION['admin_flash']=$s; }
function one($sql,$params=[]){ $r=aq($sql,$params)->fetch(PDO::FETCH_ASSOC); if(!$r){http_response_code(404);exit('Record not found');} return $r; }
function adminStart($title){ require __DIR__.'/header.php'; require __DIR__.'/navbar.php'; require __DIR__.'/sidebar.php'; echo '<main><h2>'.ae($title).'</h2>'; if(isset($_SESSION['admin_flash'])){echo '<div class="alert alert-info">'.ae($_SESSION['admin_flash']).'</div>';unset($_SESSION['admin_flash']);} }
function adminEnd(){ echo '</main>'; require __DIR__.'/footer.php'; }
function tableRows($rows,$fields,$link=null){ echo '<div class="table-responsive"><table class="table align-middle"><thead><tr>'; foreach($fields as $f=>$label) echo '<th>'.ae($label).'</th>'; if($link)echo '<th>Action</th>'; echo '</tr></thead><tbody>'; foreach($rows as $r){echo '<tr>';foreach($fields as $f=>$label)echo '<td>'.ae($r[$f]??'—').'</td>';if($link)echo '<td><a class="btn btn-sm btn-outline-success" href="'.ae($link.'?id='.$r['id']).'">View / Edit</a></td>';echo '</tr>';} echo '</tbody></table></div>';if(!$rows)echo '<p>No records found.</p>'; }
function detailRows($r){ echo '<dl class="row">';foreach($r as $k=>$v)echo '<dt class="col-sm-4">'.ae(ucwords(str_replace('_',' ',$k))).'</dt><dd class="col-sm-8">'.nl2br(ae($v??'—')).'</dd>';echo '</dl>'; }
function choices($name,$values,$current=''){echo '<select class="form-select mb-3" name="'.ae($name).'">';foreach($values as $v)echo '<option '.($v===$current?'selected':'').' value="'.ae($v).'">'.ae(ucfirst($v)).'</option>';echo '</select>';}
function paged($sql,$params=[]){$page=max(1,min(100000,(int)($_GET['page']??1)));$offset=($page-1)*25;$rows=aq($sql.' LIMIT 26 OFFSET '.$offset,$params)->fetchAll(PDO::FETCH_ASSOC);$more=count($rows)>25;return [array_slice($rows,0,25),$page,$more];}
function pager($page,$more){echo '<div class="d-flex gap-3">';foreach([$page-1=>'Previous',$page+1=>'Next'] as $n=>$label){if($n<1||($n>$page&&!$more))continue;echo '<a href="?'.ae(http_build_query(array_merge($_GET,['page'=>$n]))).'">'.$label.'</a>';}echo '</div>';}
