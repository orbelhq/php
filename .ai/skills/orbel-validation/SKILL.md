---
name: orbel-validation
description: Validate the input of an Orbel endpoint with a class of params. Use when a route takes a JSON body, a query string or an uploaded file.
---

# Validate input

The input is a class that extends `Params`, beside the controller that names it by its type. Its public properties are
the fields, their types and their attributes the rules:

```php
final class CreateUserParams extends Params
{
    #[Email, Lowercase, Max(254)]
    public string $email;

    #[Min(1), Max(80)]
    public string $name;

    public ?string $phone = null;
}
```

Only the declared fields reach the controller. A failure answers `422` with every wrong field, before the controller
runs: `{"errors": {"email": ["The email field must be a valid email address."]}}`.

| Property | What a client sends |
| --- | --- |
| `string`, `int`, `float`, `bool` | This type of JSON: `"5"` is no integer. A query is text, read as the type |
| `DateTimeImmutable`, or `#[Date] string` | `2026-12-31T20:00:00Z`, or `2026-12-31` |
| A backed enum, or `#[OneOf('id', '-id')] string` | One of the values |
| `#[ListOf('string'), Max(10)] array`, `#[ListOf(OrderLine::class), Max(50)] array` | A list of texts, or of objects whose class extends `Params` |
| Another class of params | An object |
| `UploadedFileInterface` | A file: the body is then a form, `multipart/form-data` |

- `#[Min]` and `#[Max]` bound the length of a text, the value of a number, the count of a list and the KB of a file.
  `#[Email]`, `#[Url]` and `#[Uuid]` are the formats. Bound every text and every list.
- A property without a default value is required. `?string` takes `null`.
- `#[Partial] final class UpdateUserParams extends Params`, with the fields that a change accepts: only those sent
  change.
- `#[Lowercase]` stores and compares an email in lowercase: without it, `Ada@Example.com` is another user.
- A unique value has a `UNIQUE` constraint in the migration, and the service looks for it before the write, then throws
  `TakenException`: `422`, skill `orbel-data`.
- That another resource exists is a rule of the service: `$this->venues->find($params->venue_id)` answers `404` when
  it does not.
- A rule of your own is an attribute that implements `Orbel\Validation\Rule`.

## Files

`#[Image, Max(2048)] public UploadedFileInterface $photo;` takes a JPEG, PNG, GIF or WebP, read from its content. The
service asks for `Orbel\Filesystem\Uploads` in its constructor and keeps it: `$this->uploads->store($params->photo,
'photos')` gives the path to save, `uploads/photos/<random>.png`, whose file is in `UPLOAD_PATH`. `locate($path)`
gives the file on the disk, `null` for a path that `store()` did not give, and `delete($path)` removes it. Never use
the name of the client as a path.
