<?php
function money_inr($amount){
  return '₹' . number_format($amount, 2);
}

function activeClass($currentPage, $page){
  return $currentPage === $page ? 'active' : '';
}

function getPropertyById($id, $PROPERTIES){
  foreach($PROPERTIES as $p){ if((int)$p['id'] === (int)$id) return $p; }
  return null;
}

function filterProperties($PROPERTIES, $type=null, $sub=null){
  return array_values(array_filter($PROPERTIES, function($p) use($type,$sub){
    if($type && strcasecmp($p['main_type'],$type)!==0) return false;
    if($sub && strcasecmp($p['sub_type'],$sub)!==0) return false;
    return true;
  }));
}

function similarProperties($current, $PROPERTIES, $limit=3){
  $list = array_values(array_filter($PROPERTIES, function($p) use($current){
    return $p['id'] !== $current['id'] && (
      strcasecmp($p['main_type'],$current['main_type'])===0 ||
      strcasecmp($p['sub_type'],$current['sub_type'])===0
    );
  }));
  return array_slice($list, 0, $limit);
}
?>
```

---