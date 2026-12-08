import * as S from '../core/api.js';
import { I } from '../lib/icons.js';
import { pageHeader, feedList } from '../components/common.js';

export function bookmarksView(r, meU) {
  document.title = 'Bookmarks · بقولك ايه';
  const items = S.bookmarksOf().map(post => ({ post }));
  return `${pageHeader('Bookmarks', 'Only you can see these')}${feedList(items, meU, `Save posts with ${I.bookmark} and they’ll show up here`)}`;
}
