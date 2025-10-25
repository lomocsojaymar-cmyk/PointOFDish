<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RebuildCustomersView extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'view:rebuild-customers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rebuild the customers_view database view';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Rebuilding customers_view...');

        DB::statement('DROP VIEW IF EXISTS customers_view');
        
        DB::statement("
            CREATE VIEW customers_view AS
            SELECT 
                c.id,
                c.name,
                c.phone_number,
                c.age,
                c.created_at,
                c.updated_at,
                COUNT(o.id) as orders_count,
                COALESCE(SUM(o.total_amount), 0) as total_spent,
                MAX(o.created_at) as last_order_date
            FROM customers c
            LEFT JOIN orders o ON c.id = o.customer_id
            GROUP BY c.id, c.name, c.phone_number, c.age, c.created_at, c.updated_at
        ");

        $this->info('Customers view has been rebuilt successfully!');

        return Command::SUCCESS;
    }
}
