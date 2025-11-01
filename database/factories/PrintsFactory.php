<?php
namespace Database\Factories;


use App\Models\Prints;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Prints>
 */
class PrintsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
  

    public function definition(): array
    {
        return [
            'id' => fake()->randomNumber(),
            'title' => fake()->sentence,
            'description' => fake()->paragraph,
            'date' => fake()->date,
            'photo' => fake()->imageUrl,
            'parents' => fake()->randomNumber(),
            'user_id' => fake()->randomNumber(),
            'task_id' => fake()->randomNumber(),
        ];
    }

    public function save($uid, $args)
    {
        
        if ($args['id'] == 0) {
            
            $task = Prints::create([            
                'title' => $args['title'],
                'description' => $args['description'] ?? '',
                'date' => $args['date'],
                'photo' => $args['photo'],
                'parents' => $args['parents'],
                'user_id' => $uid,
                'task_id'=>$args['task_id']
            ]);
        } else {
            $task = Prints::where('id',$args['id'])->where('user_id', $uid)->first();            
            $task->title = $args['title'] ?? '';
            $task->description = $args['description'] ?? '';
            $task->date = $args['date'];
            $task->photo = $args['photo'];
            $task->parents = $args['parents'];          
            $task->task_id=$args['task_id'];
            $task->save();
        }
    }

    public function delete(int $uid, int $id)
    {
      
        $task = Prints::where('id', $id)->where('user_id', $uid)->first();
        if ($task) {
            $task->delete();
        }
    }

    public function get_prints(int $uid)
    {
        $items = Prints::select(
            'id', 'title', 'description', 'date', 'photo', 'parents', 'user_id','date'
        )
            ->where('user_id', $uid)
            ->orderBy('id', 'desc')
            ->get();

        return $items;
    }

    public function  getOne(int $uid, int $id){
         $item = Prints::select(
            'id', 'title', 'description', 'date', 'photo', 'parents', 'user_id','date','task_id'
        )
            ->where('user_id', $uid)
            ->where('id',$id)            
            ->first();

        return $item;
    }
}