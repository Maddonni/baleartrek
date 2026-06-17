<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarImagenRequest;
use App\Http\Requests\GuardarCommentRequest;
use Illuminate\Support\Facades\File;

use App\Models\Comment;
use App\Models\Image;
use App\Models\User;
use App\Models\Meeting;


class CommentControllerCRUD extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(GuardarCommentRequest $request)
    {
        $query = Comment::orderBy('id', 'asc');

        // Si viene filtro por status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $comments = $query->paginate(6)->withQueryString();

        // Recuperamos imágenes
        foreach ($comments as $comment) {
            $image = Image::where('comment_id', '=', $comment->id)->first();
            $comment->image = $image;
        }

        return view('comment.index', [
            'comments' => $comments,
            'status' => $request->status
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::pluck('id', 'name');
        $meetings = Meeting::pluck('id', 'day');
        return view('comment.create', ['users' => $users, 'meetings' => $meetings]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GuardarCommentRequest $request)
    {
        $comment = Comment::create([
            'comment' => $request->comment,
            'score' => $request->score,
            'status' => $request->status,
            'user_id' => $request->user_id,
            'meeting_id' => $request->meeting_id,
        ]);

        if ($request->hasFile('url')) {
            $file = $request->file('url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);

            $comment->images()->create([
                'url' => $filename
            ]);
        }

        return redirect()->route('commentCRUD.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(Comment $commentCRUD)
    {
        // Recuperamos la primera imagen asociada al Comment (si existe)
        $image = Image::where('comment_id', '=', $commentCRUD->id)->first();
        $commentCRUD->image = $image; // Añadimos la tupla de la imagen al Comment

        // Mostramos el Comment específico
        return view('comment.show', ['comment' => $commentCRUD]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $commentCRUD)
    {
        $users = User::pluck('id', 'name');
        $meetings = Meeting::pluck('id', 'day');
        $images = Image::pluck('url', 'id');

        return view('comment.edit', ['comment' => $commentCRUD, 'users' => $users, 'meetings' => $meetings, 'images' => $images]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GuardarCommentRequest $request, Comment $commentCRUD)
    {
        // Validamos solo el status
        $validated = $request->validate([
            'status' => 'required|in:y,n'
        ]);

        $commentCRUD->update([
            'status' => $validated['status']
        ]);

        return redirect()->route('commentCRUD.index')->with('status', 'Success: Comment updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $commentCRUD)
    {
        // Borrar archivos físicos
        foreach ($commentCRUD->images as $image) {
            File::delete(public_path('images/' . $image->url));
        }

        $commentCRUD->images()->delete();
        $commentCRUD->delete();

        return redirect()->route('commentCRUD.index')->with('status', 'Success: Comentario y sus imágenes eliminados correctamente');
    }

    /**
     * Subida de imagen asociada a un Comment
     */
    public function image(GuardarImagenRequest $request, Comment $comment)
    {

        // Recordar que la ruta definida es
        // '/commentCRUD/{comment}/edit/image'

        $filename = time() . "." . $request->url->extension();
        $request->url->move(public_path('images'), $filename);

        Image::create(['url' => $filename, 'comment_id' => $comment->id]);

        // return a la misma pantalla para que muestre la imágen recién cargada
        return back();
    }


    /**
     * Remove the specified image from storage.
     */
    public function destroyImage(Image $image)
    {
        // Borrar el registro de la DDBB
        $image->delete();

        // Borrar la imagen del directorio public/images
        $imagePath = public_path('images/' . $image->url);
        $windowsPath = str_replace('/', DIRECTORY_SEPARATOR, $imagePath);

        File::delete($windowsPath);

        return back(); // return a la misma pantalla para que recargue sin la imágen eliminada
    }
}
