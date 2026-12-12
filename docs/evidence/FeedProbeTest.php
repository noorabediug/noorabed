<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class FeedProbeTest extends Tests\TestCase
{
    use RefreshDatabase;

    public function test_feed(): void
    {
        $owner = User::factory()->create(['name'=>'Writer']);
        $this->actingAs(User::factory()->create(['name'=>'Reader']));
        foreach (range(1, 200) as $i) {
            $owner->chirps()->create(['message'=>"entry-$i"]);
        }
        $this->get('/chirps')->assertOk();
        DB::enableQueryLog();
        $samples = [];
        for ($i=0; $i<9; $i++) {
            unset($response);
            DB::flushQueryLog();
            gc_collect_cycles();
            memory_reset_peak_usage();
            $start = memory_get_usage();
            $t = hrtime(true);
            $response = $this->get('/chirps');
            $samples[] = round((hrtime(true)-$t)/1e6, 3);
            $peaks[] = memory_get_peak_usage()-$start;
            $response->assertOk();
            $queries = DB::getQueryLog();
        }
        $items = $response->viewData('chirps');
        $sql = $queries[0];
        $plan = DB::select('EXPLAIN QUERY PLAN '.$sql['query'], $sql['bindings']);
        $result = ['ms'=>$samples,'peak_delta_bytes'=>$peaks,'html_bytes'=>strlen($response->getContent()),
            'rows'=>count($items),'first'=>$items->first()->message,'author_columns'=>array_keys($items->first()->user->getAttributes()),
            'queries'=>array_column($queries,'query'),'plan'=>array_column($plan,'detail')];
        fwrite(STDOUT, PHP_EOL.json_encode($result).PHP_EOL);
    }
}
