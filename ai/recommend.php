<?php
include('../config/db.php');

function recommendJobs($user_id){
    global $conn;

    $user = $conn->query("SELECT cv FROM users WHERE id=$user_id")->fetch();
    $keywords = explode(' ', strtolower($user['cv']));

    $jobs = $conn->query("SELECT * FROM jobs WHERE status='approved'")->fetchAll();
    $recommend = [];

    foreach($jobs as $job){
        $score = 0;
        foreach($keywords as $k){
            if(stripos($job['description'], $k) !== false) $score++;
        }
        if($score > 0) $recommend[] = $job;
    }
    return $recommend;
}
?>