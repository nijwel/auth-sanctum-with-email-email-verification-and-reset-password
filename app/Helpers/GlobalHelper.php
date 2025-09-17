<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;

if ( !function_exists( 'generate_unique_slug' ) ) {
    function generate_unique_slug( string $name, string $modelClass, $ignoreId = null ) {
        $slug         = Str::slug( $name );
        $originalSlug = $slug;
        $count        = 1;

        while ( $modelClass::where( 'slug', $slug )
            ->when( $ignoreId, fn( $query ) => $query->where( 'id', '!=', $ignoreId ) )
            ->exists() ) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }
}

if ( !function_exists( 'upload_media' ) ) {
    function upload_media( HasMedia $model, Request $request, string $field, string $collection, bool $clearExisting = false ) {
        if ( $request->hasFile( $field ) ) {
            if ( $clearExisting ) {
                $model->clearMediaCollection( $collection );
            }

            return $model->addMediaFromRequest( $field )
                ->usingFileName(
                    uniqid( $field . '_', true ) . '.' .
                    $request->file( $field )->getClientOriginalExtension()
                )
                ->toMediaCollection( $collection );
        }

        return null;
    }
}

if ( !function_exists( 'admin_current_workspace' ) ) {
    function admin_current_workspace() {
        return auth()->check() ? auth()->user()->active_workspace : null;
    }
}

if ( !function_exists( 'current_workspace_id' ) ) {
    function current_workspace_id() {
        if ( !auth()->check() ) {
            return null;
        }

        $user = auth()->user();

        //  User is Admin
        if ( $user->type == 'admin' ) {
            return $user->active_workspace?->id;
        }

        // User is Manager
        if ( $user->type == 'manager' ) {
            return $user->workspaces()->first()?->id;
        }

        return null;
    }
}

if ( !function_exists( 'current_workspace_ids' ) ) {
    function current_workspace_ids() {
        if ( !auth()->check() ) {
            return [];
        }

        $user = auth()->user();

        // Admin -> only one active workspace
        if ( $user->type === 'admin' ) {
            return $user->active_workspace ? [$user->active_workspace->id] : [];
        }

        // Manager -> all workspaces from pivot
        if ( $user->type === 'manager' ) {
            return $user->workspaces()->pluck( 'workspace_id' )->toArray();
        }

        return [];
    }
}

if ( !function_exists( 'calculateDiscount' ) ) {
    function calculateDiscount( $subtotal, $type = null, $value = null ) {
        if ( !$type || !$value ) {
            return 0;
        }

        return match ( $type ) {
            'percentage' => ( $subtotal * $value ) / 100,
            'fixed'      => $value,
            default      => 0,
        };
    }
}

if ( !function_exists( 'calculateTax' ) ) {
    function calculateTax( $amount, $type = null, $value = null ) {
        if ( !$type || !$value ) {
            return 0;
        }

        return match ( $type ) {
            'percentage' => ( $amount * $value ) / 100,
            'fixed'      => $value,
            default      => 0,
        };
    }
}

if ( !function_exists( 'logActivity' ) ) {
    function logActivity( Model $model, string $event, string $category, string $description, array $properties = [] ) {
        return $model->activities()->create( [
            'user_id'     => auth()->id(),
            'event'       => $event,
            'category'    => $category,
            'description' => $description,
            'properties'  => $properties,
        ] );
    }
}