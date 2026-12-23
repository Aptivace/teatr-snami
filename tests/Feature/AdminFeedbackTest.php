<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminFeedbackTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs((new User)->forceFill([
            'id' => 1,
            'role' => 'admin',
            'two_factor_confirmed_at' => now(),
        ]));
    }

    public function test_admin_validation_is_in_russian_even_when_the_site_uses_english(): void
    {
        app()->setLocale('en');
        $this->postJson('/admin/afishes', ['price' => -5, 'desc' => str_repeat('Я', 256)])
            ->assertUnprocessable()
            ->assertJsonPath('errors.spectacle_id.0', 'Выберите спектакль.')
            ->assertJsonPath('errors.price.0', 'Цена не может быть отрицательной. Для бесплатного входа укажите 0.')
            ->assertJsonPath('errors.desc.0', 'Сократите текст в поле «Описание» до 255 символов.');
    }

    public function test_a_bad_photo_and_missing_cast_are_reported_together(): void
    {
        $this->postJson('/admin/spectacles', [
            'images' => [UploadedFile::fake()->create('test.txt', 10, 'text/plain')],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['images.0' => 'Изображение №1 должно быть в формате JPG, PNG или GIF.'])
            ->assertJsonPath('errors.members.0', 'Добавьте в состав хотя бы одного актёра.');
    }

    public function test_html_submission_keeps_values_and_shows_all_errors(): void
    {
        $this->from('/admin/members/create')->post('/admin/members', ['role' => 'Актриса'])
            ->assertRedirect('/admin/members/create')
            ->assertSessionHasErrors(['name', 'image']);
        $this->get('/admin/members/create')
            ->assertOk()
            ->assertSee('Укажите имя и фамилию участника.')
            ->assertSee('Добавьте фотографию участника.')
            ->assertSee('Актриса');
    }
}
