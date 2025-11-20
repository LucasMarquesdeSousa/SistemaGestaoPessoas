namespace Database\Factories;

use App\Models\People;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeopleFactory extends Factory
{
    protected $model = People::class;

    public function definition()
    {
        return [
            'nome' => $this->faker->name(),
            'idade' => $this->faker->numberBetween(18, 80),
            'CPF' => $this->faker->numerify('###.###.###-##'),
        ];
    }
}
