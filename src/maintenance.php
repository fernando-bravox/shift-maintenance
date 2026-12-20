<?php
declare(strict_types=1);

// Only the local Firebase emulator is supported. No cloud credentials or live data.
function firebase(string $owner,string $method, string $path, ?array $body=null, ?string $etag=null): array {
    $headers = ['Content-Type: application/json'];
    if ($method === 'GET') $headers[] = 'X-Firebase-ETag: true';
    if ($etag !== null) $headers[] = 'If-Match: '.$etag;
    $context = stream_context_create(['http'=>[
        'method'=>$method,'header'=>$headers,'ignore_errors'=>true,'follow_location'=>0,'timeout'=>5,
        'content'=>$body===null ? '' : json_encode($body, JSON_THROW_ON_ERROR)
    ]]);
    $url = 'http://127.0.0.1:9000/orders/'.$owner.$path.'.json?ns=demo-workshop-default-rtdb';
    $raw = @file_get_contents($url,false,$context);
    $lines = $http_response_header ?? [];
    $status = (int)(explode(' ', $lines[0] ?? '')[1] ?? 0);
    if ($status === 412) throw new DomainException('Order changed. Refresh and try again.');
    if ($raw === false || $status !== 200) throw new RuntimeException('Emulator unavailable');
    $tag = null;
    foreach ($lines as $line) if (stripos($line,'etag:')===0) $tag = trim(substr($line,5));
    return [json_decode($raw,true,512,JSON_THROW_ON_ERROR),$tag];
}

function maintenance(?array $input,string $owner): array {
    if ($input !== null) {
        $action = option($input,'action',['create','advance','delete','update']);
        if ($action === 'create') {
            $row = ['title'=>title($input),'asset'=>option($input,'asset',['Pump 04','Truck 17','Motor 08','Generator 02']),
                    'priority'=>option($input,'priority',['High','Normal','Low']),'status'=>'Open','history'=>[]];
            firebase($owner,'POST','',$row);
        } else {
            $id = $input['id'] ?? null;
            if (!is_string($id) || !preg_match('/^[-_a-zA-Z0-9]{20}$/D',$id)) throw new InvalidArgumentException('Invalid order.');
            [$row,$etag] = firebase($owner,'GET','/'.$id);
            if (!$etag || !$row || $row['status'] !== ($input['from'] ?? '') || $row['status']==='Closed')
                throw new DomainException('Order changed or closed.');
            if ($action==='delete'||$action==='update') {
                if ($row['status']!=='Open') throw new DomainException('Order changed or closed.');
                if ($action==='delete') firebase($owner,'DELETE','/'.$id,null,$etag);
                else {
                    $row['title']=title($input);
                    $row['asset']=option($input,'asset',['Pump 04','Truck 17','Motor 08','Generator 02']);
                    $row['priority']=option($input,'priority',['High','Normal','Low']);
                    firebase($owner,'PUT','/'.$id,$row,$etag);
                }
            } else {
            $row['status'] = $row['status']==='Open' ? 'In progress' : 'Closed';
            $row['history'][] = ['status'=>$row['status'],'note'=>title($input),'at'=>gmdate('c')];
            firebase($owner,'PUT','/'.$id,$row,$etag);
            }
        }
    }
    [$rows] = firebase($owner,'GET','');
    $rows ??= [];
    krsort($rows);
    $result = [];
    foreach ($rows as $key=>$row) $result[] = ['id'=>$key]+$row;
    return $result;
}
