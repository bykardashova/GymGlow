<?php

class Workout
{
    public ?int $id = null;
    public int $user_id;
    public string $name;
    public string $workout_date;
    public ?string $notes = null;
}