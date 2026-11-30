<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function workshopUser(string $role): User
{
    $user = User::factory()->create();
    $user->forceFill(['role' => $role])->save();

    return $user;
}

function validCourseData(): array
{
    return [
        'name' => 'Web Development',
        'description' => 'Full-stack development course',
        'duration' => 12,
        'fee' => 450,
        'difficulty' => 'Medium',
        'is_active' => 1,
    ];
}

function validStudentData(): array
{
    return [
        'name' => 'Alex Student',
        'email' => 'alex.student@example.com',
        'phone' => '555-0101',
        'address' => '12 Training Street',
        'date_of_birth' => '2002-05-10',
    ];
}

test('regular users can view all records but cannot create or delete them', function () {
    $admin = workshopUser('admin');
    $user = workshopUser('user');
    $course = $admin->courses()->create(validCourseData());
    $student = Student::create(validStudentData());

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee('View only')
        ->assertDontSee('Add course')
        ->assertDontSee('Delete');

    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee('View only')
        ->assertDontSee('Add student')
        ->assertDontSee('Delete');

    $this->get(route('courses.show', $course))->assertOk();
    $this->get(route('students.show', $student))->assertOk();

    $this->get(route('courses.create'))->assertForbidden();
    $this->post(route('courses.store'), validCourseData())->assertForbidden();
    $this->delete(route('courses.destroy', $course))->assertForbidden();

    $this->get(route('students.create'))->assertForbidden();
    $this->post(route('students.store'), validStudentData())->assertForbidden();
    $this->delete(route('students.destroy', $student))->assertForbidden();
});

test('admins can create and delete records but cannot edit them', function () {
    $admin = workshopUser('admin');

    $this->actingAs($admin)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Add course');

    $this->post(route('courses.store'), validCourseData())
        ->assertRedirect(route('courses.index'));
    $course = Course::where('name', 'Web Development')->firstOrFail();
    $this->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));
    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    $this->get("/courses/{$course->id}/edit")->assertNotFound();
    $this->put("/courses/{$course->id}", validCourseData())->assertMethodNotAllowed();

    $this->post(route('students.store'), validStudentData())
        ->assertRedirect(route('students.index'));
    $student = Student::where('email', 'alex.student@example.com')->firstOrFail();
    $this->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));
    $this->assertDatabaseMissing('students', ['id' => $student->id]);
    $this->get("/students/{$student->id}/edit")->assertNotFound();
    $this->put("/students/{$student->id}", validStudentData())->assertMethodNotAllowed();
});
