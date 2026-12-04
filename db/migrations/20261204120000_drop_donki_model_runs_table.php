<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;
use Illuminate\Database\Capsule\Manager as Capsule;

final class DropDonkiModelRunsTable extends AbstractMigration
{
    /**
     * Migrate Up.
     *
     * DONKI-API /get/CME now carries each model run's gifs
     * (enlilList[].simulationOutputLinks), so they are read from the CME's raw
     * record and the per-run table is no longer used.
     */
    public function up(): void
    {
        Capsule::schema()->dropIfExists('donki_model_runs');
    }

    /**
     * Migrate Down.
     *
     * Recreates the table empty, as 20261013120000 made it.
     */
    public function down(): void
    {
        Capsule::schema()->create('donki_model_runs', function ($table) {
            $table->integer('run_id')->primary()->comment('DONKI nugget id of the WSA-ENLIL run');
            $table->integer('version')->nullable()->comment('Run version the images were read from');
            $table->text('images')->default('[]')->comment('JSON list of the run\'s gifs: {name: CCMC group, url}');
            $table->string('status', 10)->comment('found | none | failed');
            $table->integer('fetched_at')->comment('Unix time of the last read from CCMC');
            $table->timestamps();
        });
    }
}
