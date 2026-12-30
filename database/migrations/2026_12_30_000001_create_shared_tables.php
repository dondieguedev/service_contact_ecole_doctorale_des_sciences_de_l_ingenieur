<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Config canaux de notification par service
        if (! Schema::hasTable('contact_config')) {
            Schema::create('contact_config', function (Blueprint $t) {
                $t->id();
                $t->string('service_slug', 60)->unique();
                $t->boolean('mail_actif')->default(true);
                $t->boolean('whatsapp_actif')->default(false);
                $t->timestamps();
            });

            foreach (['attestations_service', 'iam_service', 'contact_service', 'backend_service_public'] as $slug) {
                DB::table('contact_config')->insert([
                    'service_slug'   => $slug,
                    'mail_actif'     => true,
                    'whatsapp_actif' => false,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        }

        // Messages de contact du site vitrine
        if (! Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $t) {
                $t->id();
                $t->string('nom');
                $t->string('email');
                $t->string('whatsapp', 25)->nullable();
                $t->string('sujet');
                $t->text('message');
                $t->string('statut', 20)->default('nouveau'); // nouveau | lu | repondu
                $t->timestamps();
            });
        }

        // Reponses aux messages de contact
        if (! Schema::hasTable('contact_reponses')) {
            Schema::create('contact_reponses', function (Blueprint $t) {
                $t->id();
                $t->foreignId('message_id')->constrained('contact_messages')->cascadeOnDelete();
                $t->text('contenu');
                $t->foreignId('envoye_par')->constrained('users');
                $t->string('mail_statut', 20)->default('en_attente');
                $t->string('wa_statut', 20)->default('non_applicable');
                $t->string('wa_message_id')->nullable();
                $t->timestamps();
            });
        }

        // Journal de toutes les notifications envoyees depuis tous les services
        if (! Schema::hasTable('notifications_log')) {
            Schema::create('notifications_log', function (Blueprint $t) {
                $t->id();
                $t->string('service_slug', 60);
                $t->string('canal', 20);              // mail | whatsapp
                $t->string('destinataire');
                $t->string('sujet')->nullable();
                $t->text('contenu');
                $t->string('statut', 20)->default('en_attente'); // en_attente | envoye | echec
                $t->string('convessa_message_id')->nullable();
                $t->string('erreur')->nullable();
                $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications_log');
        Schema::dropIfExists('contact_reponses');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('contact_config');
    }
};
