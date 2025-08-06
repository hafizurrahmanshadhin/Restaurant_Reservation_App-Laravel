@extends('Backend.layout')

@section('title', 'Update Event')

@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css">
    <style>
        .dropify-wrapper .dropify-message p {
            font-size: initial;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="main-content">
            @include('Backend.partials.topbar')
            <div class="body-content">
                <div class="decoration blur-2"></div>
                <div class="decoration blur-3"></div>
                <div class="container-xxl">
                    <div class="card">
                        <div class="card-header position-relative d-flex justify-content-between">
                            <h6 class="fs-17 fw-semi-bold my-1">
                                Edit Category
                            </h6>
                            <a href="{{ route('event.index') }}" class="btn btn-primary float-end btn-sm">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-xxl-12">
                                    <form method="POST" action="{{ route('event.update') }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('POST')
                                        <input name="event_id" type="hidden" value={{ $event->id }}>
                                        <div class="mb-3 row">
                                            <label for="category_id"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Category</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <select name="category_id" id="category_id"
                                                    class="form-control @error('category_id') is-invalid @enderror">
                                                    <option value="">Select Category</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                                            {{ $category->categories }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="province_id"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Province</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <select name="province_id" id="province_id"
                                                    class="form-control @error('province_id') is-invalid @enderror">
                                                    <option value="">Select Province</option>
                                                    @foreach ($provinces as $province)
                                                        <option value="{{ $province->id }}"
                                                            {{ old('province_id', $event->province_id) == $province->id ? 'selected' : '' }}>
                                                            {{ $province->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('province_id')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="event_name"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Event
                                                Name</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="event_name" id="event_name"
                                                    class="form-control @error('event_name') is-invalid @enderror"
                                                    value="{{ old('event_name', $event->event_name) }}">
                                                @error('event_name')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="location_city"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Location
                                                City</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="location_city" id="location_city"
                                                    class="form-control @error('location_city') is-invalid @enderror"
                                                    value="{{ old('location_city', $event->location_city) }}">
                                                @error('location_city')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="event_date"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Event
                                                Date</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="date" name="event_date" id="event_date"
                                                    class="form-control @error('event_date') is-invalid @enderror"
                                                    value="{{ old('event_date', $event->event_date) }}">
                                                @error('event_date')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
{{-- @dd(\Carbon\Carbon::parse($event->event_time)->format('H:i')) --}}
                                        <div class="mb-3 row">
                                            <label for="event_time"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Event
                                                Time</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="time" name="event_time" id="event_time"
                                                    class="form-control @error('event_time') is-invalid @enderror"
                                                    value="{{ old('event_time', \Carbon\Carbon::parse($event->event_time)->format('H:i')) }}">
                                                {{-- @error('event_time')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror --}}
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="allowed_person"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Allowed
                                                Person</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <select name="allowed_person" id="allowed_person"
                                                    class="form-control @error('allowed_person') is-invalid @enderror">
                                                    <option value="1"
                                                        {{ old('allowed_person') == 1 ? 'selected' : '' }}>Male</option>
                                                    <option value="2"
                                                        {{ old('allowed_person') == 2 ? 'selected' : '' }}>Female</option>
                                                    <option value="3"
                                                        {{ old('allowed_person') == 3 ? 'selected' : '' }}>Both</option>
                                                </select>
                                                @error('allowed_person')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="age_limitation"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Age
                                                Limitation</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="number" name="age_limitation" id="age_limitation"
                                                    class="form-control @error('age_limitation') is-invalid @enderror"
                                                    value="{{ old('age_limitation', $event->age_limitation) }}">
                                                @error('age_limitation')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="tag"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Tag</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="tag" id="tag"
                                                    class="form-control @error('tag') is-invalid @enderror"
                                                    value="{{ old('tag', $event->tag) }}">
                                                @error('tag')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="event_link"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Event
                                                Link</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="event_link" id="event_link"
                                                    class="form-control @error('event_link') is-invalid @enderror"
                                                    value="{{ old('event_link', $event->event_link) }}">
                                                @error('event_link')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="last_deadline_date"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Last
                                                Deadline Date</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="date" name="last_deadline_date" id="last_deadline_date"
                                                    class="form-control @error('last_deadline_date') is-invalid @enderror"
                                                    value="{{ old('last_deadline_date', \Carbon\Carbon::parse($event->last_deadline_date)->format('H:i')) }}">
                                                @error('last_deadline_date')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="last_deadline_time"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Last
                                                Deadline Time</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="time" name="last_deadline_time" id="last_deadline_time"
                                                    class="form-control @error('last_deadline_time') is-invalid @enderror"
                                                    value="{{ old('last_deadline_time', $event->last_deadline_time) }}">
                                                {{-- @error('last_deadline_time')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror --}}
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="tiktok_follower_limitation"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Tiktok
                                                Follower Limitation</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="number" name="tiktok_follower_limitation"
                                                    id="tiktok_follower_limitation"
                                                    class="form-control @error('tiktok_follower_limitation') is-invalid @enderror"
                                                    value="{{ old('tiktok_follower_limitation', $event->tiktok_follower_limitation) }}">
                                                @error('tiktok_follower_limitation')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="instragram_follower_limitation"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Instragram
                                                Follower Limitation</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="number" name="instragram_follower_limitation"
                                                    id="instragram_follower_limitation"
                                                    class="form-control @error('instragram_follower_limitation') is-invalid @enderror"
                                                    value="{{ old('instragram_follower_limitation', $event->instragram_follower_limitation) }}">
                                                @error('instragram_follower_limitation')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="mb-3 row">
                                            <label for="subscriber_limitation"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Instragram
                                                Follower Limitation</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="number" name="subscriber_limitation"
                                                    id="subscriber_limitation"
                                                    class="form-control @error('subscriber_limitation') is-invalid @enderror"
                                                    value="{{ old('subscriber_limitation', $event->subscriber_limitation) }}">
                                                @error('subscriber_limitation')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="event_contact_number"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Event
                                                Contact Number</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="event_contact_number"
                                                    id="event_contact_number"
                                                    class="form-control @error('event_contact_number') is-invalid @enderror"
                                                    value="{{ old('event_contact_number', $event->event_contact_number) }}">
                                                @error('event_contact_number')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="event_rating"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Event
                                                Rating</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="number" step="0.1" name="event_rating"
                                                    id="event_rating"
                                                    class="form-control @error('event_rating') is-invalid @enderror"
                                                    value="{{ old('event_rating', $event->event_rating) }}">
                                                @error('event_rating')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="task_deadline_date"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Task
                                                Deadline Date</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="date" name="task_deadline_date" id="task_deadline_date"
                                                    class="form-control @error('task_deadline_date') is-invalid @enderror"
                                                    value="{{ old('task_deadline_date', $event->task_deadline_date) }}">
                                                @error('task_deadline_date')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="task_deadline_time"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Task
                                                Deadline Time</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="time" name="task_deadline_time" id="task_deadline_time"
                                                    class="form-control @error('task_deadline_time') is-invalid @enderror"
                                                    value="{{ old('task_deadline_time', $event->task_deadline_time) }}">
                                                @error('task_deadline_time')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>



                                        <div class="mb-3 row">
                                            <label for="note"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Note</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="note" id="note"
                                                    class="form-control @error('note') is-invalid @enderror"
                                                    value="{{ old('note', $event->note) }}">
                                                @error('note')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="note_describe"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14 required">Note
                                                Describe</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="text" name="note_describe" id="note_describe"
                                                    class="form-control @error('note_describe') is-invalid @enderror"
                                                    value="{{ old('note_describe', $event->note_describe) }}">
                                                @error('note_describe')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="event_description"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Event
                                                Description</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <textarea name="event_description" id="event_description"
                                                    class="form-control @error('event_description') is-invalid @enderror" rows="5">{{ old('event_description', $event->event_description) }}</textarea>
                                                @error('event_description')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="event_image"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Event
                                                Image</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="file" name="event_image" id="event_image"
                                                    class="form-control dropify @error('event_image') is-invalid @enderror"
                                                    data-height="200"
                                                    data-default-file="{{ asset($event->event_image) }}">
                                                @error('event_image')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="submit_short_video_tiktok"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Short
                                                Video TikTok</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="checkbox" name="submit_short_video_tiktok"
                                                    id="submit_short_video_tiktok"
                                                    class="form-check-input @error('submit_short_video_tiktok') is-invalid @enderror"
                                                    value="{{ old('submit_short_video_tiktok', $event->submit_short_video_tiktok) }}">
                                                @error('submit_short_video_tiktok')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="submit_short_video_youtube"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Short
                                                Video Youtube</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="checkbox" name="submit_short_video_youtube"
                                                    id="submit_short_video_youtube"
                                                    class="form-check-input @error('submit_short_video_youtube') is-invalid @enderror"
                                                    value="{{ old('submit_short_video_youtube', $event->submit_short_video_youtube) }}">
                                                @error('submit_short_video_youtube')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="submit_short_video_instragram"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Short
                                                Video Instragram</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="checkbox" name="submit_short_video_instragram"
                                                    id="submit_short_video_instragram"
                                                    class="form-check-input @error('submit_short_video_instragram') is-invalid @enderror"
                                                    value="1">
                                                @error('submit_short_video_instragram')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="gender_qualification"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Gender
                                                Qualification</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="checkbox" name="gender_qualification"
                                                    id="gender_qualification"
                                                    class="form-check-input @error('gender_qualification') is-invalid @enderror"
                                                    value="1">
                                                @error('gender_qualification')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="age_qualification"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Age
                                                Qualification</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="checkbox" name="age_qualification" id="age_qualification"
                                                    class="form-check-input @error('age_qualification') is-invalid @enderror"
                                                    value="1">
                                                @error('age_qualification')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="subscribe_qualification"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Subscribe
                                                Qualification</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="checkbox" name="subscribe_qualification"
                                                    id="subscribe_qualification"
                                                    class="form-check-input @error('subscribe_qualification') is-invalid @enderror"
                                                    value="1">
                                                @error('subscribe_qualification')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="instagram_follower_qualification"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Instagram
                                                Follower Qualification</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="checkbox" name="instagram_follower_qualification"
                                                    id="instagram_follower_qualification"
                                                    class="form-check-input @error('instagram_follower_qualification') is-invalid @enderror"
                                                    value="1">
                                                @error('instagram_follower_qualification')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="tiktok_follower_qualification"
                                                class="col-sm-4 col-md-12 col-lg-3 text-start text-sm-end text-md-start text-lg-end col-form-label fw-medium fs-14">Tiktok
                                                Follower Qualification</label>
                                            <div class="col-sm-8 col-md-12 col-lg-9 col-xl-7">
                                                <input type="checkbox" name="tiktok_follower_qualification"
                                                    id="tiktok_follower_qualification"
                                                    class="form-check-input @error('tiktok_follower_qualification') is-invalid @enderror"
                                                    value="1">
                                                @error('tiktok_follower_qualification')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col-sm-12 text-center">
                                                <button type="submit"
                                                    class="btn btn-primary fw-semi-bold">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('Backend.partials.footer')
        <div class="overlay"></div>
    </div>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
        });
    </script>
@endpush
