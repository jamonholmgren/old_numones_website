<?php 
  // meta title |.....................................................................| 70 characters max
  meta("title", "Edit Users");
  // meta description |.....................................................................................................................................................| 150 characters max
  meta("description", "");
  if(!user_is_admin()) redirect("/users/login/?redirect=" . $_SERVER['REQUEST_URI']);

  load_libraries(array("form", "notice"));
  
  $action = segment(0);
  $id = segment(1);
  
  if($action == "edit" && $id) {
    redirect("/users/edit/{$id}/");
  } else {
    $users = db_query("SELECT * FROM users ORDER BY display_name");
  }

  app_include("header");
?>
  <div id="content">
    <? if($action == "edit"): ?>
    <? else: ?>
      <? if(is_array($users)): ?>
        <h2>Users <small class="back"><a href="/admin/">&laquo; Back to Admin</a></small></h2>
          
          <table class="cart users-table">
            <thead>
              <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Address</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <? foreach($users as $user): ?>
                <? $profile = user_profile_get($user['id']) ?>
                <? $address = "{$profile['shipping_address1']}" ?>
                <? $address .= $profile['shipping_address2'] ? "<br>{$profile['shipping_address2']}" : "" ?>
                <? $address .= $profile['shipping_city'] ? "<br>{$profile['shipping_city']}, " : "<br>" ?>
                <? $address .= "{$profile['shipping_state']}" ?>
                <? $address .= " {$profile['shipping_zip']}" ?>
                <tr>
                  <td><a href="/users/edit/<?=$user['id']?>/"><?=$user['display_name'] ? $user['display_name'] : $user['username']?></a></td>
                  <td><?=$user['email']?></td>
                  <td><?=$address?></td>
                  <td><a href="/users/edit/<?=$user['id']?>/">Edit</a>&nbsp;<a href="/users/delete/<?=$user['id']?>/">Delete</a></td>
                </tr>
              <? endforeach; ?>
            </tbody>
          </table>
        <?/*<ul class="users">
          <? // foreach($users as $user): ?>
            <li><a href="/users/edit/<?=$user['id']?>/"><?=$user['display_name'] ? $user['display_name'] : $user['username']?></a></li>
          <? // endforeach; ?>
        </ul> */?>
      <? endif; ?>
    <? endif; ?>
  </div>
<? app_include("footer"); ?>