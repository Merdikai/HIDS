from rest_framework.decorators import api_view
from rest_framework.response import Response
from .appearance_model import Theme, UserTheme


@api_view(['GET'])
def get_user_theme(request):
    user_id = request.GET.get('user_id')
    role = request.GET.get('role')

    if not user_id or not role:
        return Response({'theme': 'light'})

    try:
        ut = UserTheme.objects.select_related('theme').get(
            user_id=user_id,
            role=role
        )
        return Response({'theme': ut.theme.key})
    except UserTheme.DoesNotExist:
        return Response({'theme': 'light'})


@api_view(['POST'])
def set_user_theme(request):
    user_id = request.data.get('user_id')
    role = request.data.get('role')
    theme_key = request.data.get('theme')

    if not all([user_id, role, theme_key]):
        return Response({'error': 'Invalid data'}, status=400)

    theme, _ = Theme.objects.get_or_create(
        key=theme_key,
        defaults={'name': theme_key.capitalize()}
    )

    UserTheme.objects.update_or_create(
        user_id=user_id,
        role=role,
        defaults={'theme': theme}
    )

    return Response({'status': 'ok'})
