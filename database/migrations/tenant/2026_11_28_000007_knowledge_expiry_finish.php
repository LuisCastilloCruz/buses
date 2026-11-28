<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
class KnowledgeExpiryFinish extends Migration {
 public function up(){DB::connection('tenant')->getSchemaBuilder()->table('aireception_knowledge_documents',function(Blueprint $t){$t->date('expires_at')->nullable();});}
 public function down(){throw new RuntimeException('Review retention before removing expiry controls.');}
}
