<?php
/** Private laboratory defaults never overwrite an existing channel policy. */
final class NativeLocalChannelConfiguration {
 public static function merge(array $existing,int $business):array {
  if(isset($existing['tenant'])&&$existing['tenant']!==$business)throw new RuntimeException('Existing channel tenant mismatch');
  $merged=$existing+['tenant'=>$business,'ollamaEnabled'=>true,'ollamaModel'=>'qwen3:1.7b','ollamaKeepAlive'=>0,'monthlyCapUnits'=>1000,'maxRequestUnits'=>1];
  if(!is_bool($merged['ollamaEnabled'])||!in_array($merged['ollamaModel'],['qwen3:1.7b','qwen3:4b'],true)||!in_array($merged['ollamaKeepAlive'],[0,'2m'],true)||!is_int($merged['monthlyCapUnits'])||$merged['monthlyCapUnits']<1||!is_int($merged['maxRequestUnits'])||$merged['maxRequestUnits']<1||$merged['maxRequestUnits']>$merged['monthlyCapUnits'])throw new RuntimeException('Invalid existing local channel policy');
  return $merged;
 }
}
