<?php
namespace App\Domain\Task\Infrastructure;
use App\Domain\Task\TaskRepositoryInterface;
use App\Models\Task as EloquentTask;
use App\Domain\Task\Task;
use MongoDB\Builder\Expression;
use MongoDB\Builder\Accumulator;
use MongoDB\Builder\Type\Sort;
use MongoDB\Builder\Query;
use Carbon\Carbon;
use MongoDB\BSON\ObjectId;
use Illuminate\Database\Eloquent\Collection;
class TaskRepository implements TaskRepositoryInterface {

    public function __construct()
    {
    }

    public function findById(string $uid, string $id): Task|null
    {
        $uid = $this->ObjectId($uid);
        $id = $this->ObjectId($id);
        if ($uid == false || $id == false) {
            return null;
        }
        $taskModel=EloquentTask::with('prints')
            ->where('user_id', $uid)
            ->where('id', $id)
        ->first();


        if($taskModel==null){
            return null;
        }

        return new Task(
            $taskModel->id,
            $taskModel->exp_number,
            $taskModel->title,
            $taskModel->description,
            $taskModel->status,
            $taskModel->source,
            $taskModel->user_id,
            $taskModel->created_at,
            $taskModel->updated_at,
            $taskModel->prints
        );
    }


    private function tasksToModels(Collection $tasks){
         $taskModels=[];
        foreach($tasks as $t){
            $taskModels[]=new Task(
                $t->id,
                $t->exp_number,
                $t->title,
                $t->description,
                $t->status,
                $t->source,
                $t->user_id,
                $t->created_at,
                $t->updated_at,
                $t->prints
            );
        }
      
        return $taskModels;
    }


    public function findByExpNumber(string $uid, int $expNumber): array
    {
        $uid = $this->ObjectId($uid);
        if ($uid == false) {
            return [];
        }
        $tasks=EloquentTask::with('prints')
            ->where('user_id', $uid)
            ->where('exp_number', $expNumber)
            ->orderBy('created_at', 'DESC')->get();
        
        $taskModels=$this->tasksToModels($tasks);        
        return $taskModels;
    }

    public function findByTitle(string $uid, string $title): array
    {
        $uid = $this->ObjectId($uid);
        if ($uid == false) {
            return [];
        }
        $tasks=EloquentTask::with('prints')
            ->where('user_id', $uid)
            ->where('title', $title)
            ->orderBy('created_at', 'DESC')->get();
        
        $taskModels=$this->tasksToModels($tasks);        
        return $taskModels;
    }

    public function all(string $uid): array
    {
        $uid = $this->ObjectId($uid);
        if ($uid == false) {
            return [];
        }
        $tasks = EloquentTask::where('user_id', $uid)
            ->get();

        $taskModels = $this->tasksToModels($tasks);

        return $taskModels;
    }

    public function allByIds(string $uid, array $ids): array
    {
        $uid = $this->ObjectId($uid);
        if ($uid == false) {
            return [];
        }
        $tasks = EloquentTask::with('prints')
            ->where('user_id', $uid)
            ->whereIn('id', $ids)->get();
        $taskModels=$this->tasksToModels($tasks);    
        return $taskModels;
    }


    private function ObjectId(string|null $id)
    {
        try {
            $uid = new ObjectId($id);
        } catch (\Exception $e) {
            $uid = false;
        }
        return $uid;
    }


    public function aggregated(string $uid, ?int $exp_number = null, ?string $title = null, ?bool $status = null, ?string $source = null, ?string $date = null): array
    {
        $uid = $this->ObjectId($uid);
        if ($uid == false) {
            return [];
        }
        $havingWheres = [Query::query(amount: Query::gt(0))];
        $wheres = [
            Query::query(user_id: Query::eq($uid))
        ];


        if ($exp_number != null) {
            $wheres[] = Query::query(exp_number: Query::eq((int) $exp_number));

        }



        if ($title != null) {

            $wheres[] = Query::query(title: Query::regex($title));
            #$havingWheres[] = Query::query(title: Query::regex($title));


        }
        if ($status != null && $status != 0) {

            #$query->having('status', $status);
            #$wheres[] = Query::query(status: Query::eq((int) $status));
            $havingWheres[] = Query::query(status: Query::eq((int) $status));
        }
        if ($source != null) {
            #$wheres[] = Query::query(source: Query::eq($source));
            $havingWheres[] = Query::query(source: Query::eq((string) $source));

        }
        if ($date != null) {
            $havingWheres[] = Query::query(countDates: Query::gt(0));
        }

        $pipeline = EloquentTask::aggregate()
            ->match(
                Query::and(
                    ...$wheres
                )
            )

            ->group(
                _id: Expression::fieldPath('exp_number'),
                amount: Accumulator::count(),
                datetime: Accumulator::max(Expression::fieldPath('created_at')),
                title: Accumulator::last(Expression::fieldPath('title')),
                description: Accumulator::last(Expression::fieldPath('description')),
                status: Accumulator::last(Expression::fieldPath('status')),
                source: Accumulator::last(Expression::fieldPath('source')),

                dates: Accumulator::push(
                    Expression::cond(
                        if: Expression::eq(
                            Expression::dateToString(Expression::dateFieldPath('created_at'), Expression::literal('%Y-%m-%d')),
                            Expression::literal($date)
                        ),
                        then: Expression::dateToString(Expression::dateFieldPath('created_at'), Expression::literal('%Y-%m-%d')),
                        else: '$$REMOVE'
                    )
                )
            )
            ->addFields(
                countDates: Expression::size(Expression::fieldPath('dates'))
            )
            ->match(
                Query::and(
                    ...$havingWheres // Use the conditions that filter the *aggregated* fields
                )
            )
            ->sort(datetime: Sort::Desc);

        $resultsCollection = $pipeline->get();

        #print_r($wheres);
        #print_r($havingWheres);
        $formattedResults = $resultsCollection->map(function ($item) {
            // $item->datetime is the MongoDB\BSON\UTCDateTime object

            // 1. Convert the BSON UTCDateTime object to a standard PHP DateTime object
            $dateTimeObject = $item['datetime']->toDateTime();

            // 2. Wrap the standard DateTime object in Carbon
            $carbonInstance = Carbon::instance($dateTimeObject);

            // 3. Add the formatted date to the item array/object
            $item['datetime'] = $carbonInstance->format('Y-m-d');
            /*
            foreach ($item['dates'] as $key => $value) {
                $dateTimeObject = $value->toDateTime();
                $carbonInstance = Carbon::instance($dateTimeObject);
                $item['dates'][$key] = $carbonInstance->format('Y-m-d');
            }*/

            $item['exp_number'] = $item['_id'];
            unset($item['_id']);

            return $item;
        });
        return $formattedResults->toArray();

    }

    public function nextExpNumber(string $uid):int{
        $uid = $this->ObjectId($uid);
        $max_id = EloquentTask::where('user_id', $uid)->max('exp_number');
        
        if ($max_id == null) {
            $max_id = 0;
        }
        $max_id = $max_id + 1;
        
        return $max_id;
    }

    public function save(Task $task):mixed
    {
        // Use Eloquent's updateOrCreate method for saving or updating the task  
        
        $task=$task->toArray();
       
        $args=[];

        $keys=[
            'exp_number','title','description','status','source','user_id','created_at','updated_at'
        ];
        foreach($keys as $key){
            if(isset($task[$key])){
                $args[$key]=$task[$key];
            }
        }
        $args['user_id'] = $this->ObjectId($args['user_id']);
        if ($args['user_id'] == false) {
            return false;
        }
       
        $t = EloquentTask::updateOrCreate(
            ['id' => $this->ObjectId($task['id'])], // Finds an existing task by ID
            $args
        );
     
        return new Task(
            $t->id,
            $t->exp_number,
            $t->title,
            $t->description,
            $t->status,
            $t->source,
            $t->user_id,
            $t->created_at,
            $t->updated_at,
            $t->prints
        );
    }

    public function delete(string $uid, string $id): void
    {
        $uid = $this->ObjectId($uid);
        if ($uid == false) {
            return;
        }
        EloquentTask::where('user_id', $uid)
            ->where('id', $id)
            ->delete();
    }

    public function deleteAll(string $uid): void
    {
        $uid = $this->ObjectId($uid);
        if ($uid == false) {
            return;
        }
        EloquentTask::where('user_id', $uid)
            ->delete();
    }  
}