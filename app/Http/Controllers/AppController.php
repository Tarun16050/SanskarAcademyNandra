<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;


/**
 * Common base controller for the application.
 *
 * Every app controller should extend this class:
 *     class StudentController extends AppController
 *
 * Shared data lives in $this->web and is passed to every view
 * rendered through $this->render().
 */
abstract class AppController extends Controller
{
    /**
     * Common data shared with all controllers and their views.
     *
     * @var array<string, mixed>
     */
    protected array $web = [];

    public function __construct()
    {
        $this->web = [
            'app_name' => config('app.name'),
            'title' => config('app.name'),
            'page_title' => '',
            'breadcrumbs' => [],
        ];
        $this->web['country'] = $this->setRedisData('Country', 'name', 'id', ['is_active' => true]);
        $this->web['states'] = $this->setRedisData('State', 'name', 'id', ['is_active' => true]);
        $this->web['districts'] = $this->setRedisData('District', 'name', 'id', ['is_active' => true]);
        $this->web['subDistricts'] = $this->setRedisData('SubDistrict', 'name', 'id', ['is_active' => true]);
        $this->web['villages'] = $this->setRedisData('Village', 'name', 'id', ['is_active' => true]);
    }

    /**
     * Get a [key => value] list from any model, cached in Redis for 24 hours.
     *
     * Example: $this->setRedisData('District', 'name', 'id', ['state_id' => 5, 'is_active' => true]);
     *
     * @param  string  $model  Model name in App\Models, e.g. 'State'
     * @param  string  $value  Column used as the array value, e.g. 'name'
     * @param  string  $key  Column used as the array key, e.g. 'id'
     * @param  array<string, mixed>  $conditions  Where conditions, e.g. ['is_active' => true]
     * @return array<int|string, mixed>
     */
    protected function setRedisData(string $model, string $value, string $key = 'id', array $conditions = []): array
    {
        $modelClass = 'App\\Models\\'.$model;

        return Cache::store('redis')->remember(
            $this->redisKey($model, $value, $key, $conditions),
            now()->addDay(),
            fn () => $modelClass::query()
                ->where($conditions)
                ->orderBy($value)
                ->pluck($value, $key)
                ->toArray()
        );
    }

    /**
     * Delete a cached list so the next call reloads it from the database.
     * Call this after adding, editing or deleting a record.
     *
     * @param  array<string, mixed>  $conditions
     */
    protected function forgetRedisData(string $model, string $value, string $key = 'id', array $conditions = []): void
    {
        Cache::store('redis')->forget($this->redisKey($model, $value, $key, $conditions));
    }

    /**
     * Build a unique cache key, e.g. "state_list_name_id_<hash of conditions>".
     *
     * @param  array<string, mixed>  $conditions
     */
    private function redisKey(string $model, string $value, string $key, array $conditions): string
    {
        ksort($conditions);

        return strtolower($model).'_list_'.$value.'_'.$key.($conditions ? '_'.md5(json_encode($conditions)) : '');
    }

    /**
     * Render a view with $this->web merged with any extra data.
     *
     * @param  array<string, mixed>  $data
     */
    protected function render(string $view, array $data = []): View
    {
        // The logged-in user is read here, not in the constructor: Laravel builds
        // controllers before the session middleware runs, so auth() is empty there.
        $web = array_merge($this->web, ['user' => Auth::user()]);

        return view($view, array_merge($web, ['web' => $web], $data));
    }
}
