@props(['course' => null])

<x-form-input name="name" label="Course Name"
              :value="$course?->name" />

<x-form-input name="code" label="Course Code"
              :value="$course?->code" />

<x-form-textarea name="description" label="Description"
                 :value="$course?->description" />

<x-form-input name="credits" label="Credits" type="number"
              :value="$course?->credits" />